#!/usr/bin/env python3
"""
TG Transfer Tool — Desktop App launcher
Runs the FastAPI backend in a background thread and opens a native window
via pywebview. No terminal commands, no XAMPP needed — just run this file
(or the built .exe).
"""
import os
import sys
import time
import socket
import threading
import requests # អ្នកត្រូវ install: pip install requests
import webbrowser

def check_for_updates():
    current_version = "3.0"
    repo_url = "https://api.github.com/repos/Lazyboy063/Tools-Transfer-Member/releases/latest"
    
    try:
        response = requests.get(repo_url, timeout=5)
        if response.status_code == 200:
            latest_data = response.json()
            latest_version = latest_data['tag_name'].replace('v', '') # ឧទាហរណ៍: បើ tag គឺ v3.1 វានឹងកាត់ v ចេញសល់ 3.1
            
            if latest_version > current_version:
                return True # មាន version ថ្មី
    except:
        pass # បើអត់អ៊ីនធឺណិត ក៏កម្មវិធីនៅតែដើរធម្មតា
    return False

# Resolve base dir for both source run and PyInstaller frozen .exe
if getattr(sys, "frozen", False):
    # បើវាជា .exe ដែល Build រួច
    application_path = os.path.dirname(sys.executable)
else:
    # បើវាជាកូដ Python ធម្មតា (ពេល Debug)
    application_path = os.path.dirname(os.path.abspath(__file__))
    # ប្ដូរទៅ Folder នោះភ្លាមៗ ដើម្បីឱ្យវាស្គាល់ File ទាំងអស់
os.chdir(application_path)
# បញ្ជាក់ឱ្យប្រាកដថា Path ត្រូវនឹង Folder ខាងលើ
print(f"Working Directory: {os.getcwd()}")
HOST = "127.0.0.1"
PORT = 8000


def _port_open(host, port):
    with socket.socket(socket.AF_INET, socket.SOCK_STREAM) as s:
        s.settimeout(0.4)
        return s.connect_ex((host, port)) == 0


def start_backend():
    import uvicorn
    import sys
    
    # ទីតាំងពិតប្រាកដនៃ folder api
    api_path = os.path.join(application_path, 'api')
    
    # បន្ថែមវាទៅ sys.path ដើម្បីឱ្យ import main បាន
    if api_path not in sys.path:
        sys.path.append(api_path)
    
    # លុប os.chdir(api_path) ចេញ ព្រោះវាជាមូលហេតុធ្វើឱ្យ error
    
    from main import app # type: ignore
    
    config = uvicorn.Config(
        app, 
        host=HOST, 
        port=PORT, 
        log_level="warning",
        factory=False 
    )
    server = uvicorn.Server(config)
    server.install_signal_handlers = lambda: None
    server.run()

def wait_for_backend(timeout=30):
    start = time.time()
    while time.time() - start < timeout:
        if _port_open(HOST, PORT):
            return True
        time.sleep(0.3)
    return False


def main():
    # ទី ១: ឆែកមើល Update មុនគេ
    if check_for_updates():
        # បើមាន update ឱ្យវាលោត dialog ប្រាប់អតិថិជន
        import webview
        # បង្ហាញ dialog ប្រាប់ថាមាន version ថ្មី
        # (ចំណាំ៖ ត្រូវហៅ dialog ក្រោយពេល webview.start ឬក្នុង window.loaded)
    
    # ទី ២: បើក Backend (កូដដដែលរបស់អ្នក)
    if not _port_open(HOST, PORT):
        t = threading.Thread(target=start_backend, daemon=True)
        t.start()

    import webview # type: ignore
    window = webview.create_window(
        "TG Transfer Tool",
        f"http://{HOST}:{PORT}/",
        width=1280,
        height=860,
        min_size=(900, 600),
        text_select=True,
    )
    # gui=None lets pywebview pick the best backend (EdgeChromium on Windows)
    webview.start()


if __name__ == "__main__":
    main()
