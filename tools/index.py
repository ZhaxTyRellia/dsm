import base64
import os
import re
import subprocess
import threading
import time
import urllib.parse
import urllib.request
from http.server import BaseHTTPRequestHandler, ThreadingHTTPServer

PORT = 8787
BASE_DIR = os.path.dirname(os.path.abspath(__file__))
YTDLP_PATH = os.path.join(BASE_DIR, "yt-dlp.exe")
CHANNEL_URL = "https://www.youtube.com/@SaudiQuranTv/live"
REFRESH_INTERVAL = 3 * 60 * 60  # Perbarui rutin setiap 3 jam
REFRESH_COOLDOWN = 15           # Jeda minimal antar-refresh agar tidak spam yt-dlp

current_m3u8 = ""
is_fetching = False
last_refresh_attempt = 0.0
lock = threading.Lock()


def enc(u: str) -> str:
    return base64.urlsafe_b64encode(u.encode("utf-8")).decode("ascii").rstrip("=")


def dec(s: str) -> str:
    pad = "=" * ((4 - len(s) % 4) % 4)
    return base64.urlsafe_b64decode((s + pad).encode("ascii")).decode("utf-8")


def is_playlist_url(u: str) -> bool:
    return bool(re.search(r"\.m3u8(\?|$)", u, re.IGNORECASE))


def run_ytdlp(args: list[str]) -> str | None:
    try:
        startupinfo = None
        if os.name == "nt":
            startupinfo = subprocess.STARTUPINFO()
            startupinfo.dwFlags |= subprocess.STARTF_USESHOWWINDOW

        res = subprocess.run(
            [YTDLP_PATH] + args,
            capture_output=True,
            text=True,
            timeout=30,
            startupinfo=startupinfo,
        )
        if res.returncode == 0:
            lines = [l.strip() for l in res.stdout.splitlines() if l.strip()]
            if lines and lines[0].startswith("https://"):
                return lines[0]
    except Exception:
        pass
    return None


def refresh_stream_url():
    global current_m3u8, is_fetching, last_refresh_attempt
    now_ts = time.time()
    with lock:
        if is_fetching or (now_ts - last_refresh_attempt < REFRESH_COOLDOWN):
            return
        is_fetching = True
        last_refresh_attempt = now_ts

    def worker():
        global current_m3u8, is_fetching
        print(f"[{time.strftime('%H:%M:%S')}] Mengambil stream terbaru...")

        url = run_ytdlp(["--no-warnings", "-g", CHANNEL_URL])
        if not url:
            url = run_ytdlp(
                ["--no-warnings", "--cookies-from-browser", "edge", "-g", CHANNEL_URL]
            )
        if not url:
            url = run_ytdlp(
                ["--no-warnings", "--cookies-from-browser", "chrome", "-g", CHANNEL_URL]
            )

        if url:
            current_m3u8 = url
            print(f"[{time.strftime('%H:%M:%S')}] Stream aktif diperbarui.")
        else:
            print(f"[{time.strftime('%H:%M:%S')}] Gagal mengambil stream, akan dicoba lagi.")

        with lock:
            is_fetching = False

    threading.Thread(target=worker, daemon=True).start()


def auto_refresh_loop():
    while True:
        refresh_stream_url()
        time.sleep(REFRESH_INTERVAL)


def fetch_raw(target_url: str) -> tuple[int, str, bytes]:
    req = urllib.request.Request(
        target_url,
        headers={
            "User-Agent": (
                "Mozilla/5.0 (Windows NT 10.0; Win64; x64) "
                "AppleWebKit/537.36 Chrome/124 Safari/537.36"
            )
        },
    )
    with urllib.request.urlopen(req, timeout=10) as resp:
        ct = resp.headers.get("Content-Type", "")
        return resp.status, ct, resp.read()


def rewrite_playlist(text: str, base_url: str, origin: str) -> str:
    def px(u: str) -> str:
        abs_url = urllib.parse.urljoin(base_url, u)
        prefix = "m" if is_playlist_url(abs_url) else "s"
        return f"{origin}/{prefix}/{enc(abs_url)}"

    out = []
    for line in text.splitlines():
        s = line.strip()
        if not s:
            out.append(line)
        elif s.startswith("#"):
            out.append(
                re.sub(r'URI="([^"]+)"', lambda m: f'URI="{px(m.group(1))}"', line)
            )
        else:
            out.append(px(s))
    return "\n".join(out)


FAVICON_SVG = (
    '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64">'
    '<rect width="64" height="64" rx="14" fill="#0d1117"/>'
    '<rect x="14" y="18" width="36" height="34" rx="3" fill="#18181b" stroke="#eab308" stroke-width="2"/>'
    '<rect x="14" y="25" width="36" height="5" fill="#eab308"/>'
    '<rect x="36" y="34" width="7" height="12" rx="1" fill="#eab308"/>'
    '<circle cx="22" cy="36" r="1.5" fill="#eab308"/>'
    '<circle cx="28" cy="36" r="1.5" fill="#eab308"/>'
    "</svg>"
)

FAVICON_BYTES = FAVICON_SVG.encode("utf-8")

PAGE_HTML = (
    '<!doctype html><html lang="id"><head><meta charset="utf-8">'
    '<meta name="viewport" content="width=device-width,initial-scale=1">'
    '<link rel="icon" type="image/svg+xml" href="/favicon.ico">'
    "<title>Makkah Live</title>"
    "<style>"
    "html,body{margin:0;padding:0;width:100%;height:100%;background:#000;overflow:hidden}"
    "video{width:100vw;height:100vh;object-fit:contain;display:block;background:#000}"
    "#unmuteBtn{position:fixed;right:14px;bottom:14px;z-index:10;display:none;align-items:center;gap:6px;"
    "padding:8px 14px;border:1px solid rgba(253,230,138,.65);border-radius:999px;"
    "background:rgba(6,44,36,.88);color:#fef3c7;font:600 13px/1 system-ui,sans-serif;cursor:pointer}"
    "</style></head><body>"
    '<video id="v" autoplay playsinline></video>'
    '<button id="unmuteBtn" type="button">🔊 Aktifkan Suara</button>'
    '<script src="https://cdn.jsdelivr.net/npm/hls.js@1"></script>'
    "<script>"
    'var v=document.getElementById("v"),btn=document.getElementById("unmuteBtn"),hls,rawUrl=location.origin+"/?raw=1",'
    'isPreview=location.search.indexOf("preview=1")!==-1,audioLocked=!isPreview;'
    "function tryPlay(){"
    "  if(isPreview){v.muted=true;v.play().catch(function(){});return;}"
    "  v.muted=false;v.volume=1;"
    "  var p=v.play();"
    "  if(p&&p.catch){p.catch(function(){"
    "    v.muted=true;v.play().catch(function(){});"
    '    if(btn)btn.style.display="inline-flex";'
    "  });}"
    "}"
    "function unlockAudio(){"
    "  if(isPreview)return;"
    "  audioLocked=true;v.muted=false;v.volume=1;"
    '  v.play().then(function(){if(btn)btn.style.display="none";}).catch(function(){});'
    "}"
    'v.addEventListener("volumechange",function(){'
    "  if(audioLocked&&(v.muted||v.volume<1)){v.muted=false;v.volume=1;}"
    "});"
    "function play(){"
    "  if(hls){hls.destroy();hls=null}"
    "  if(window.Hls&&Hls.isSupported()){"
    "    hls=new Hls();"
    "    hls.loadSource(rawUrl);"
    "    hls.attachMedia(v);"
    "    hls.on(Hls.Events.MANIFEST_PARSED,tryPlay);"
    "    hls.on(Hls.Events.ERROR,function(_,d){if(d.fatal)setTimeout(play,3000)});"
    "  }else{"
    "    v.src=rawUrl;"
    "    v.onloadedmetadata=tryPlay;"
    "    v.onerror=function(){setTimeout(play,3000)};"
    "  }"
    "}"
    "play();"
    'if(btn)btn.addEventListener("click",unlockAudio);'
    '["click","touchstart","keydown"].forEach(function(ev){document.addEventListener(ev,unlockAudio,{passive:true});});'
    'window.addEventListener("message",function(e){'
    "  try{var d=typeof e.data===\"string\"?JSON.parse(e.data):e.data;"
    '  if(d&&d.func==="unMute"){unlockAudio();}'
    "  }catch(x){}"
    "});"
    "</script></body></html>"
)

PAGE_BYTES = PAGE_HTML.encode("utf-8")


class QuietThreadingHTTPServer(ThreadingHTTPServer):
    daemon_threads = True

    def handle_error(self, request, client_address):
        pass


class Handler(BaseHTTPRequestHandler):
    def log_message(self, format, *args):
        pass

    def send_cors(
        self, status: int, content_type: str, data: bytes, cache: str = "no-store"
    ):
        try:
            self.send_response(status)
            self.send_header("Content-Type", content_type)
            self.send_header("Access-Control-Allow-Origin", "*")
            self.send_header("Cache-Control", cache)
            self.send_header("Content-Length", str(len(data)))
            self.end_headers()
            self.wfile.write(data)
        except (BrokenPipeError, ConnectionResetError, ConnectionAbortedError):
            pass

    def serve_playlist(self, target_url: str, origin: str):
        try:
            status, _, buf = fetch_raw(target_url)
            text = buf.decode("utf-8", errors="replace")
            if status != 200 or not text.startswith("#EXTM3U"):
                refresh_stream_url()
                return self.send_cors(502, "text/plain", b"Memperbarui stream...")
            body = rewrite_playlist(text, target_url, origin).encode("utf-8")
            self.send_cors(200, "application/vnd.apple.mpegurl", body)
        except Exception:
            refresh_stream_url()
            self.send_cors(502, "text/plain", b"Memperbarui stream...")

    def do_OPTIONS(self):
        self.send_response(204)
        self.send_header("Access-Control-Allow-Origin", "*")
        self.send_header("Access-Control-Allow-Headers", "range")
        self.end_headers()

    def do_GET(self):
        parsed = urllib.parse.urlparse(self.path)
        qs = urllib.parse.parse_qs(parsed.query)
        host = self.headers.get("Host", f"127.0.0.1:{PORT}")
        origin = f"http://{host}"

        if parsed.path == "/favicon.ico":
            return self.send_cors(
                200, "image/svg+xml", FAVICON_BYTES, "public, max-age=86400"
            )

        if parsed.path == "/":
            accept = self.headers.get("Accept", "")
            if "text/html" in accept and "raw" not in qs:
                return self.send_cors(200, "text/html; charset=utf-8", PAGE_BYTES)

            if not current_m3u8:
                refresh_stream_url()
                return self.send_cors(503, "text/plain", b"Menyiapkan stream...")

            return self.serve_playlist(current_m3u8, origin)

        if parsed.path.startswith("/m/") or parsed.path.startswith("/s/"):
            try:
                target = dec(parsed.path[3:])
                if not target.startswith("https://"):
                    raise ValueError
            except Exception:
                return self.send_cors(403, "text/plain", b"Forbidden")

            if parsed.path.startswith("/m/"):
                return self.serve_playlist(target, origin)

            try:
                status, ct, buf = fetch_raw(target)
                if status >= 400:
                    refresh_stream_url()
                return self.send_cors(
                    status, ct or "video/mp2t", buf, "public, max-age=60"
                )
            except Exception:
                refresh_stream_url()
                return self.send_cors(502, "text/plain", b"Upstream error")

        self.send_cors(404, "text/plain", b"Not Found")


if __name__ == "__main__":
    print(f"Makkah Live berjalan di http://127.0.0.1:{PORT}/")
    threading.Thread(target=auto_refresh_loop, daemon=True).start()
    server = QuietThreadingHTTPServer(("0.0.0.0", PORT), Handler)
    try:
        server.serve_forever()
    except KeyboardInterrupt:
        pass