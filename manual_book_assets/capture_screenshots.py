import os
import time
from playwright.sync_api import sync_playwright

SCREENSHOT_DIR = r"C:\xampp\htdocs\opera_digital\manual_book_assets\screenshots"
os.makedirs(SCREENSHOT_DIR, exist_ok=True)

pages_to_capture = [
    {"name": "01_halaman_login", "url": "http://127.0.0.1:8000/login", "auth": False},
    {"name": "02_dashboard_utama", "url": "http://127.0.0.1:8000/dashboard", "auth": True},
    {"name": "03_master_profil_instansi", "url": "http://127.0.0.1:8000/master/profil", "auth": True},
    {"name": "04_master_pengguna_user", "url": "http://127.0.0.1:8000/master/user", "auth": True},
    {"name": "05_master_pptk", "url": "http://127.0.0.1:8000/master/pptk", "auth": True},
    {"name": "06_master_mapping_rekening", "url": "http://127.0.0.1:8000/master/mapping-rekening", "auth": True},
    {"name": "07_master_kategori_rekening", "url": "http://127.0.0.1:8000/master/kategori-rekening", "auth": True},
    {"name": "08_master_rekening_belanja", "url": "http://127.0.0.1:8000/master/rekening-belanja", "auth": True},
    {"name": "09_master_pagu_anggaran", "url": "http://127.0.0.1:8000/master/pagu-anggaran", "auth": True},
    {"name": "10_master_rekanan_vendor", "url": "http://127.0.0.1:8000/master/rekanan", "auth": True},
    {"name": "11_master_bank", "url": "http://127.0.0.1:8000/master/bank", "auth": True},
    {"name": "12_transaksi_kontrak_list", "url": "http://127.0.0.1:8000/transaksi/kontrak", "auth": True},
    {"name": "13_transaksi_kontrak_form", "url": "http://127.0.0.1:8000/transaksi/kontrak/create", "auth": True},
    {"name": "14_transaksi_realisasi_list", "url": "http://127.0.0.1:8000/transaksi/realisasi", "auth": True},
    {"name": "15_transaksi_realisasi_form", "url": "http://127.0.0.1:8000/transaksi/realisasi/create", "auth": True},
    {"name": "16_transaksi_pergeseran_pagu_list", "url": "http://127.0.0.1:8000/transaksi/pergeseran-pagu", "auth": True},
    {"name": "17_transaksi_pergeseran_pagu_form", "url": "http://127.0.0.1:8000/transaksi/pergeseran-pagu/create", "auth": True},
    {"name": "18_pusat_laporan", "url": "http://127.0.0.1:8000/laporan", "auth": True},
    {"name": "19_laporan_realisasi_anggaran", "url": "http://127.0.0.1:8000/laporan/realisasi-anggaran", "auth": True},
    {"name": "20_laporan_kontrak_pengadaan", "url": "http://127.0.0.1:8000/laporan/kontrak", "auth": True},
    {"name": "21_laporan_pergeseran_pagu", "url": "http://127.0.0.1:8000/laporan/pergeseran-pagu", "auth": True},
]

def capture_all():
    with sync_playwright() as p:
        browser = p.chromium.launch(headless=True)
        context = browser.new_context(viewport={"width": 1440, "height": 900})
        page = context.new_page()

        # 1. Capture Login
        print("Capturing login page...")
        page.goto("http://127.0.0.1:8000/login", wait_until="networkidle")
        time.sleep(1)
        page.screenshot(path=os.path.join(SCREENSHOT_DIR, "01_halaman_login.png"))

        # Perform Login
        print("Logging in as admin...")
        page.fill("input[name='email']", "admin@opera.digital")
        page.fill("input[name='password']", "password")
        page.click("button[type='submit']")
        page.wait_for_url("**/dashboard", timeout=10000)
        time.sleep(1)

        for item in pages_to_capture:
            if not item["auth"]:
                continue
            name = item["name"]
            url = item["url"]
            print(f"Capturing {name} from {url}...")
            try:
                page.goto(url, wait_until="networkidle", timeout=15000)
                time.sleep(1)
                img_path = os.path.join(SCREENSHOT_DIR, f"{name}.png")
                page.screenshot(path=img_path, full_page=False)
                print(f"Saved: {img_path}")
            except Exception as e:
                print(f"Failed to capture {name}: {e}")

        browser.close()

if __name__ == "__main__":
    capture_all()
