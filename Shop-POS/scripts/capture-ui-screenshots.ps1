[CmdletBinding()]
param(
    [string]$BaseUrl = 'http://127.0.0.1:8000',
    [string]$Username = 'owner41041',
    [string]$Password = 'pass1234',
    [string]$OutputDir = 'docs/screenshots',
    [int]$DebugPort = 9222
)

$ErrorActionPreference = 'Stop'

function Get-BrowserPath {
    $candidates = @(
        'C:\Program Files\Microsoft\Edge\Application\msedge.exe',
        'C:\Program Files (x86)\Microsoft\Edge\Application\msedge.exe'
    )

    foreach ($candidate in $candidates) {
        if (Test-Path $candidate) {
            return $candidate
        }
    }

    throw 'Microsoft Edge was not found on this machine.'
}

function Receive-CdpMessage {
    param(
        [Parameter(Mandatory)]
        [System.Net.WebSockets.ClientWebSocket]$Socket
    )

    $buffer = New-Object byte[] 65536
    $stream = New-Object System.IO.MemoryStream

    do {
        $segment = [System.ArraySegment[byte]]::new($buffer)
        $result = $Socket.ReceiveAsync($segment, [Threading.CancellationToken]::None).GetAwaiter().GetResult()

        if ($result.MessageType -eq [System.Net.WebSockets.WebSocketMessageType]::Close) {
            throw 'The browser debugging socket closed unexpectedly.'
        }

        $stream.Write($buffer, 0, $result.Count)
    } while (-not $result.EndOfMessage)

    $json = [System.Text.Encoding]::UTF8.GetString($stream.ToArray())
    return $json | ConvertFrom-Json
}

function Send-CdpCommand {
    param(
        [Parameter(Mandatory)]
        [System.Net.WebSockets.ClientWebSocket]$Socket,
        [Parameter(Mandatory)]
        [string]$Method,
        [hashtable]$Params = @{}
    )

    $script:MessageId++
    $payload = @{
        id     = $script:MessageId
        method = $Method
        params = $Params
    } | ConvertTo-Json -Compress -Depth 100

    $bytes = [System.Text.Encoding]::UTF8.GetBytes($payload)
    $segment = [System.ArraySegment[byte]]::new($bytes)
    $Socket.SendAsync($segment, [System.Net.WebSockets.WebSocketMessageType]::Text, $true, [Threading.CancellationToken]::None).GetAwaiter().GetResult()

    while ($true) {
        $message = Receive-CdpMessage -Socket $Socket

        if ($null -ne $message.id -and $message.id -eq $script:MessageId) {
            if ($null -ne $message.error) {
                throw "CDP error calling ${Method}: $($message.error.message)"
            }

            return $message.result
        }
    }
}

function Invoke-JavaScript {
    param(
        [Parameter(Mandatory)]
        [System.Net.WebSockets.ClientWebSocket]$Socket,
        [Parameter(Mandatory)]
        [string]$Expression
    )

    return Send-CdpCommand -Socket $Socket -Method 'Runtime.evaluate' -Params @{
        expression    = $Expression
        awaitPromise  = $true
        returnByValue = $true
    }
}

function Wait-ForDebugTarget {
    param(
        [int]$Port
    )

    $versionUrl = "http://127.0.0.1:$Port/json/version"

    for ($attempt = 0; $attempt -lt 40; $attempt++) {
        try {
            $null = Invoke-RestMethod -UseBasicParsing $versionUrl
            return
        } catch {
            Start-Sleep -Milliseconds 250
        }
    }

    throw 'Timed out waiting for the browser debug endpoint.'
}

function Get-PageTarget {
    param(
        [int]$Port
    )

    $targets = Invoke-RestMethod -UseBasicParsing "http://127.0.0.1:$Port/json/list"
    $pageTarget = $targets | Where-Object { $_.type -eq 'page' } | Select-Object -First 1

    if ($null -eq $pageTarget) {
        throw 'No debuggable page target was found.'
    }

    return $pageTarget
}

function Save-Screenshot {
    param(
        [Parameter(Mandatory)]
        [System.Net.WebSockets.ClientWebSocket]$Socket,
        [Parameter(Mandatory)]
        [string]$Path
    )

    $result = Send-CdpCommand -Socket $Socket -Method 'Page.captureScreenshot' -Params @{
        format               = 'png'
        fromSurface          = $true
        captureBeyondViewport = $true
    }

    [System.IO.File]::WriteAllBytes($Path, [Convert]::FromBase64String($result.data))
    Write-Host "Saved screenshot: $Path"
}

function Navigate-And-Wait {
    param(
        [Parameter(Mandatory)]
        [System.Net.WebSockets.ClientWebSocket]$Socket,
        [Parameter(Mandatory)]
        [string]$Url,
        [int]$DelayMs = 2500
    )

    Send-CdpCommand -Socket $Socket -Method 'Page.navigate' -Params @{ url = $Url } | Out-Null
    Start-Sleep -Milliseconds $DelayMs

    Invoke-JavaScript -Socket $Socket -Expression @"
(() => {
  if (document.fonts && document.fonts.ready) {
    return document.fonts.ready.then(() => true);
  }
  return true;
})()
"@ | Out-Null

    Start-Sleep -Milliseconds 500
}

$browserPath = Get-BrowserPath
$resolvedOutputDir = Join-Path (Get-Location) $OutputDir
$profileDir = Join-Path (Get-Location) 'storage/app/doc-browser-profile'

New-Item -ItemType Directory -Force -Path $resolvedOutputDir | Out-Null
New-Item -ItemType Directory -Force -Path $profileDir | Out-Null

$args = @(
    '--headless=new',
    '--disable-gpu',
    '--no-sandbox',
    '--hide-scrollbars',
    '--no-first-run',
    '--no-default-browser-check',
    '--remote-debugging-address=127.0.0.1',
    "--remote-debugging-port=$DebugPort",
    "--user-data-dir=$profileDir",
    '--window-size=1440,2200'
)

$browser = Start-Process -FilePath $browserPath -ArgumentList $args -PassThru

try {
    Wait-ForDebugTarget -Port $DebugPort
    $pageTarget = Get-PageTarget -Port $DebugPort

    $socket = [System.Net.WebSockets.ClientWebSocket]::new()
    $socket.ConnectAsync([Uri]$pageTarget.webSocketDebuggerUrl, [Threading.CancellationToken]::None).GetAwaiter().GetResult() | Out-Null

    try {
        $script:MessageId = 0

        Send-CdpCommand -Socket $socket -Method 'Page.enable' | Out-Null
        Send-CdpCommand -Socket $socket -Method 'Runtime.enable' | Out-Null
        Send-CdpCommand -Socket $socket -Method 'Emulation.setDeviceMetricsOverride' -Params @{
            mobile              = $false
            width               = 1440
            height              = 2200
            deviceScaleFactor   = 1
            screenWidth         = 1440
            screenHeight        = 2200
            dontSetVisibleSize  = $false
        } | Out-Null

        Navigate-And-Wait -Socket $socket -Url "$BaseUrl/login" -DelayMs 2500
        Save-Screenshot -Socket $socket -Path (Join-Path $resolvedOutputDir 'login-screen.png')

        $escapedUsername = $Username.Replace('\', '\\').Replace("'", "\'")
        $escapedPassword = $Password.Replace('\', '\\').Replace("'", "\'")

        Invoke-JavaScript -Socket $socket -Expression @"
(() => {
  const username = document.getElementById('username');
  const password = document.getElementById('password');
  const form = document.getElementById('login-form');
  if (!username || !password || !form) {
    throw new Error('Login form was not found.');
  }
  username.value = '$escapedUsername';
  password.value = '$escapedPassword';
  form.submit();
  return true;
})()
"@ | Out-Null

        Start-Sleep -Milliseconds 4500

        $loggedInPath = (Invoke-JavaScript -Socket $socket -Expression 'location.pathname').result.value
        Write-Host "Current path after login: $loggedInPath"
        if ($loggedInPath -notin @('/home', '/')) {
            throw "Login did not reach the dashboard. Current path: $loggedInPath"
        }

        $pages = @(
            @{ Url = "$BaseUrl/home"; File = 'dashboard-home.png'; Delay = 3500 },
            @{ Url = "$BaseUrl/products"; File = 'products-list.png'; Delay = 3500 },
            @{ Url = "$BaseUrl/business/settings"; File = 'business-settings.png'; Delay = 3500 },
            @{ Url = "$BaseUrl/backup"; File = 'backup-manager.png'; Delay = 3000 }
        )

        foreach ($page in $pages) {
            Write-Host "Capturing $($page.Url)"
            Navigate-And-Wait -Socket $socket -Url $page.Url -DelayMs $page.Delay
            Invoke-JavaScript -Socket $socket -Expression 'window.scrollTo(0, 0); true;' | Out-Null
            Start-Sleep -Milliseconds 400
            Save-Screenshot -Socket $socket -Path (Join-Path $resolvedOutputDir $page.File)
        }
    } finally {
        if ($socket.State -eq [System.Net.WebSockets.WebSocketState]::Open) {
            try {
                $socket.CloseOutputAsync([System.Net.WebSockets.WebSocketCloseStatus]::NormalClosure, 'done', [Threading.CancellationToken]::None).GetAwaiter().GetResult() | Out-Null
            } catch {
                # Some browser builds close the socket immediately after the last command.
            }
        }
        $socket.Dispose()
    }
} finally {
    if (-not $browser.HasExited) {
        $browser | Stop-Process -Force
    }
}

Write-Host "Screenshots saved to $resolvedOutputDir"
