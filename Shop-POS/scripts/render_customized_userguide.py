from __future__ import annotations

import argparse
from html import escape
from pathlib import Path
import re


ROOT = Path(__file__).resolve().parents[1]


def convert_inline(text: str) -> str:
    text = escape(text)
    text = re.sub(r"`([^`]+)`", lambda m: f"<code>{escape(m.group(1))}</code>", text)
    text = re.sub(r"\*\*([^*]+)\*\*", lambda m: f"<strong>{escape(m.group(1))}</strong>", text)
    return text


def close_lists(parts: list[str], state: dict[str, bool]) -> None:
    if state["ul"]:
        parts.append("</ul>")
        state["ul"] = False
    if state["ol"]:
        parts.append("</ol>")
        state["ol"] = False


def render_markdown(markdown: str) -> str:
    parts: list[str] = []
    state = {"ul": False, "ol": False, "code": False}

    for raw_line in markdown.splitlines():
        line = raw_line.rstrip()
        stripped = line.strip()

        if stripped.startswith("```"):
            close_lists(parts, state)
            if state["code"]:
                parts.append("</code></pre>")
                state["code"] = False
            else:
                parts.append("<pre><code>")
                state["code"] = True
            continue

        if state["code"]:
            parts.append(escape(line))
            continue

        if not stripped:
            close_lists(parts, state)
            continue

        heading = re.match(r"^(#{1,6})\s+(.*)$", stripped)
        if heading:
            close_lists(parts, state)
            level = len(heading.group(1))
            parts.append(f"<h{level}>{convert_inline(heading.group(2))}</h{level}>")
            continue

        image = re.match(r"^!\[(.*?)\]\((.*?)\)$", stripped)
        if image:
            close_lists(parts, state)
            alt = escape(image.group(1))
            src = escape(image.group(2))
            parts.append(
                f'<figure><img src="{src}" alt="{alt}"><figcaption>{alt}</figcaption></figure>'
            )
            continue

        ul_item = re.match(r"^-\s+(.*)$", stripped)
        if ul_item:
            if state["ol"]:
                parts.append("</ol>")
                state["ol"] = False
            if not state["ul"]:
                parts.append("<ul>")
                state["ul"] = True
            parts.append(f"<li>{convert_inline(ul_item.group(1))}</li>")
            continue

        ol_item = re.match(r"^\d+\.\s+(.*)$", stripped)
        if ol_item:
            if state["ul"]:
                parts.append("</ul>")
                state["ul"] = False
            if not state["ol"]:
                parts.append("<ol>")
                state["ol"] = True
            parts.append(f"<li>{convert_inline(ol_item.group(1))}</li>")
            continue

        close_lists(parts, state)
        parts.append(f"<p>{convert_inline(stripped)}</p>")

    if state["code"]:
        parts.append("</code></pre>")
    close_lists(parts, state)

    return "\n".join(parts)


def build_html(body: str, title: str, subtitle: str, source_label: str) -> str:
    return f"""<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{escape(title)}</title>
  <style>
    :root {{
      --ink: #102a43;
      --muted: #486581;
      --line: #d9e2ec;
      --panel: #f8fbfd;
      --brand: #0d5e86;
      --brand-2: #1cb5bd;
    }}

    * {{
      box-sizing: border-box;
    }}

    body {{
      margin: 0;
      font-family: "Segoe UI", Arial, sans-serif;
      color: var(--ink);
      line-height: 1.6;
      background: #eef5f7;
    }}

    .page {{
      max-width: 980px;
      margin: 0 auto;
      background: #ffffff;
      padding: 42px 54px 64px;
    }}

    .hero {{
      padding: 28px 32px;
      border-radius: 24px;
      color: #ffffff;
      background: linear-gradient(135deg, #053b51 0%, var(--brand) 52%, var(--brand-2) 100%);
      margin-bottom: 32px;
      box-shadow: 0 24px 50px rgba(5, 59, 81, 0.18);
    }}

    .hero h1 {{
      margin: 0 0 10px;
      font-size: 34px;
      line-height: 1.15;
    }}

    .hero p {{
      margin: 0;
      color: rgba(255, 255, 255, 0.92);
      font-size: 16px;
    }}

    h1, h2, h3, h4 {{
      color: var(--ink);
      line-height: 1.25;
    }}

    h2 {{
      margin-top: 34px;
      padding-top: 10px;
      border-top: 1px solid var(--line);
      font-size: 25px;
    }}

    h3 {{
      margin-top: 24px;
      font-size: 19px;
    }}

    p {{
      margin: 12px 0;
    }}

    ul, ol {{
      margin: 12px 0 18px 22px;
      padding: 0;
    }}

    li {{
      margin: 6px 0;
    }}

    code {{
      font-family: Consolas, "Courier New", monospace;
      background: #f0f4f8;
      padding: 2px 6px;
      border-radius: 6px;
      color: #243b53;
      font-size: 0.95em;
    }}

    pre {{
      background: #0f172a;
      color: #e2e8f0;
      padding: 18px 20px;
      border-radius: 14px;
      overflow: hidden;
      white-space: pre-wrap;
      word-break: break-word;
    }}

    pre code {{
      background: transparent;
      color: inherit;
      padding: 0;
    }}

    figure {{
      margin: 20px 0 28px;
      page-break-inside: avoid;
    }}

    img {{
      width: 100%;
      height: auto;
      display: block;
      border: 1px solid var(--line);
      border-radius: 16px;
      box-shadow: 0 12px 30px rgba(16, 42, 67, 0.12);
      background: #ffffff;
    }}

    figcaption {{
      margin-top: 10px;
      color: var(--muted);
      font-size: 13px;
      text-align: center;
    }}

    .footer-note {{
      margin-top: 40px;
      padding-top: 18px;
      border-top: 1px solid var(--line);
      color: var(--muted);
      font-size: 13px;
    }}

    @page {{
      margin: 18mm 14mm;
    }}

    @media print {{
      body {{
        background: #ffffff;
      }}

      .page {{
        max-width: none;
        margin: 0;
        padding: 0;
      }}

      a {{
        color: inherit;
        text-decoration: none;
      }}
    }}
  </style>
</head>
<body>
  <main class="page">
    <section class="hero">
      <h1>{escape(title)}</h1>
      <p>{escape(subtitle)}</p>
    </section>
    {body}
    <p class="footer-note">Generated from <code>{escape(source_label)}</code> for this repository build.</p>
  </main>
</body>
</html>
"""


def parse_args() -> argparse.Namespace:
    parser = argparse.ArgumentParser()
    parser.add_argument(
        "--input",
        default="docs/customized-userguide.md",
        help="Input markdown path relative to repo root.",
    )
    parser.add_argument(
        "--output",
        default="docs/customized-userguide.html",
        help="Output HTML path relative to repo root.",
    )
    parser.add_argument(
        "--title",
        default="Shop POS Customized User Guide",
        help="Document title shown in HTML/PDF output.",
    )
    parser.add_argument(
        "--subtitle",
        default="Desktop-ready SQLite build, Diaba Technologies branding, updated onboarding, recovery tools, current UI screenshots.",
        help="Short subtitle shown on the cover section.",
    )
    return parser.parse_args()


def main() -> None:
    args = parse_args()
    markdown_path = ROOT / args.input
    html_path = ROOT / args.output

    markdown = markdown_path.read_text(encoding="utf-8")
    body = render_markdown(markdown)
    html = build_html(body, args.title, args.subtitle, args.input)
    html_path.write_text(html, encoding="utf-8")
    print(f"Wrote {html_path}")


if __name__ == "__main__":
    main()
