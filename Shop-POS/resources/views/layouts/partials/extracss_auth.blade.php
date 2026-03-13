   <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
    <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
    <style>
        body.auth-screen {
            min-height: 100vh;
            background:
                radial-gradient(circle at 16% 18%, rgba(91, 242, 239, 0.18), transparent 18%),
                radial-gradient(circle at 86% 10%, rgba(51, 187, 255, 0.18), transparent 16%),
                linear-gradient(135deg, #022d58 0%, #075f95 46%, #18bcc8 100%);
            background-attachment: fixed;
        }

    </style>

    <style type="text/css">
        /*
      * Pattern lock css
      * Pattern direction
      * http://ignitersworld.com/lab/patternLock.html
      */
        .patt-wrap {
            z-index: 10;
        }

        .patt-circ.hovered {
            background-color: #cde2f2;
            border: none;
        }

        .patt-circ.hovered .patt-dots {
            display: none;
        }

        .patt-circ.dir {
            background-image: url("http://pos.test/img/pattern-directionicon-arrow.png");
            background-position: center;
            background-repeat: no-repeat;
        }

        .patt-circ.e {
            -webkit-transform: rotate(0);
            transform: rotate(0);
        }

        .patt-circ.s-e {
            -webkit-transform: rotate(45deg);
            transform: rotate(45deg);
        }

        .patt-circ.s {
            -webkit-transform: rotate(90deg);
            transform: rotate(90deg);
        }

        .patt-circ.s-w {
            -webkit-transform: rotate(135deg);
            transform: rotate(135deg);
        }

        .patt-circ.w {
            -webkit-transform: rotate(180deg);
            transform: rotate(180deg);
        }

        .patt-circ.n-w {
            -webkit-transform: rotate(225deg);
            transform: rotate(225deg);
        }

        .patt-circ.n {
            -webkit-transform: rotate(270deg);
            transform: rotate(270deg);
        }

        .patt-circ.n-e {
            -webkit-transform: rotate(315deg);
            transform: rotate(315deg);
        }
    </style>
    <style>
        .auth-screen .right-col {
            position: relative;
        }

        .auth-screen .right-col::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                linear-gradient(120deg, rgba(255, 255, 255, 0.06), rgba(255, 255, 255, 0)),
                radial-gradient(circle at 50% 0%, rgba(255, 255, 255, 0.12), transparent 35%);
            pointer-events: none;
        }

        .auth-header-brand img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .auth-header-brand--uploaded {
            width: min(170px, 38vw) !important;
            height: 56px !important;
            padding: 8px 12px !important;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.16);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.14);
            backdrop-filter: blur(8px);
        }

        .auth-card-logo {
            max-height: 112px;
            width: auto;
            object-fit: contain;
        }

        .auth-card-logo--uploaded {
            max-width: min(100%, 320px);
        }

        .auth-status-banner {
            position: relative;
            z-index: 2;
            max-width: 480px;
            margin: 0 auto 16px;
            padding: 12px 16px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.94);
            color: #12344d;
            font-size: 14px;
            font-weight: 600;
            box-shadow: 0 18px 40px rgba(2, 45, 88, 0.18);
        }

        @media (max-width: 767px) {
            .auth-header-brand--uploaded {
                width: min(128px, 40vw) !important;
                height: 44px !important;
                padding: 6px 10px !important;
            }

            .auth-card-logo {
                max-height: 84px;
            }
        }
    </style>
    <style>
        .action-link[data-v-1552a5b6] {
            cursor: pointer;
        }
    </style>
    <style>
        .action-link[data-v-397d14ca] {
            cursor: pointer;
        }
    </style>
    <style>
        .action-link[data-v-49962cc0] {
            cursor: pointer;
        }
    </style>

<link href="{{ asset('css/tailwind/app.css') }}" rel="stylesheet">
