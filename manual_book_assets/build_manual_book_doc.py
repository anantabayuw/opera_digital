import os
import docx
from docx import Document
from docx.shared import Inches, Pt, RGBColor
from docx.enum.text import WD_ALIGN_PARAGRAPH
from docx.enum.table import WD_TABLE_ALIGNMENT, WD_ALIGN_VERTICAL
from docx.oxml import OxmlElement, parse_xml
from docx.oxml.ns import nsdecls, qn

def set_cell_background(cell, fill_hex):
    tcPr = cell._tc.get_or_add_tcPr()
    shd = parse_xml(f'<w:shd {nsdecls("w")} w:fill="{fill_hex}"/>')
    tcPr.append(shd)

def set_cell_margins(cell, top=120, bottom=120, left=180, right=180):
    tcPr = cell._tc.get_or_add_tcPr()
    tcMar = parse_xml(f'''
        <w:tcMar {nsdecls("w")}>
            <w:top w:w="{top}" w:type="dxa"/>
            <w:bottom w:w="{bottom}" w:type="dxa"/>
            <w:left w:w="{left}" w:type="dxa"/>
            <w:right w:w="{right}" w:type="dxa"/>
        </w:tcMar>
    ''')
    tcPr.append(tcMar)

def set_table_borders(table, color="CCCCCC", sz="4", val="single"):
    tblPr = table._tbl.tblPr
    borders = parse_xml(f'''
        <w:tblBorders {nsdecls("w")}>
            <w:top w:val="{val}" w:sz="{sz}" w:space="0" w:color="{color}"/>
            <w:bottom w:val="{val}" w:sz="{sz}" w:space="0" w:color="{color}"/>
            <w:left w:val="none"/>
            <w:right w:val="none"/>
            <w:insideH w:val="{val}" w:sz="{sz}" w:space="0" w:color="{color}"/>
            <w:insideV w:val="none"/>
        </w:tblBorders>
    ''')
    tblPr.append(borders)

def add_callout_box(doc, title, text, box_type="info"):
    # colors
    if box_type == "tip":
        bg_color = "F0FDF4"
        border_color = "22C55E"
        title_prefix = "💡 TIPS: "
        title_color = RGBColor(22, 101, 52)
    elif box_type == "warning":
        bg_color = "FFFBEB"
        border_color = "F59E0B"
        title_prefix = "⚠️ PERINGATAN: "
        title_color = RGBColor(146, 64, 14)
    elif box_type == "important":
        bg_color = "FEF2F2"
        border_color = "EF4444"
        title_prefix = "❗ PENTING: "
        title_color = RGBColor(153, 27, 27)
    else: # info
        bg_color = "F0F9FF"
        border_color = "0284C7"
        title_prefix = "📌 INFORMASI: "
        title_color = RGBColor(12, 74, 110)

    tbl = doc.add_table(rows=1, cols=1)
    tbl.alignment = WD_TABLE_ALIGNMENT.CENTER
    cell = tbl.cell(0, 0)
    cell.width = Inches(6.5)
    set_cell_background(cell, bg_color)
    set_cell_margins(cell, top=140, bottom=140, left=200, right=200)

    # set left border thick, others none
    tcPr = cell._tc.get_or_add_tcPr()
    borders = parse_xml(f'''
        <w:tcBorders {nsdecls("w")}>
            <w:left w:val="single" w:sz="24" w:space="0" w:color="{border_color}"/>
            <w:top w:val="none"/>
            <w:right w:val="none"/>
            <w:bottom w:val="none"/>
        </w:tcBorders>
    ''')
    tcPr.append(borders)

    p = cell.paragraphs[0]
    p.paragraph_format.space_before = Pt(2)
    p.paragraph_format.space_after = Pt(4)
    run_t = p.add_run(f"{title_prefix}{title}\n")
    run_t.bold = True
    run_t.font.name = "Segoe UI"
    run_t.font.size = Pt(10.5)
    run_t.font.color.rgb = title_color

    run_b = p.add_run(text)
    run_b.font.name = "Segoe UI"
    run_b.font.size = Pt(9.5)
    run_b.font.color.rgb = RGBColor(51, 65, 85)

    doc.add_paragraph().paragraph_format.space_after = Pt(6)

def add_heading_styled(doc, text, level):
    h = doc.add_heading(text, level=level)
    h.paragraph_format.keep_with_next = True
    run = h.runs[0]
    run.font.name = "Segoe UI Semibold"
    
    if level == 1:
        h.paragraph_format.space_before = Pt(18)
        h.paragraph_format.space_after = Pt(8)
        run.font.size = Pt(16)
        run.font.color.rgb = RGBColor(30, 58, 138) # Dark Navy
    elif level == 2:
        h.paragraph_format.space_before = Pt(14)
        h.paragraph_format.space_after = Pt(6)
        run.font.size = Pt(13)
        run.font.color.rgb = RGBColor(2, 132, 199) # Bright Blue
    elif level == 3:
        h.paragraph_format.space_before = Pt(10)
        h.paragraph_format.space_after = Pt(4)
        run.font.size = Pt(11)
        run.font.color.rgb = RGBColor(51, 65, 85) # Slate
    return h

def add_image_with_caption(doc, img_path, caption_text, width_inch=6.2):
    if os.path.exists(img_path):
        p_img = doc.add_paragraph()
        p_img.alignment = WD_ALIGN_PARAGRAPH.CENTER
        p_img.paragraph_format.space_before = Pt(8)
        p_img.paragraph_format.space_after = Pt(4)
        run_img = p_img.add_run()
        run_img.add_picture(img_path, width=Inches(width_inch))

        p_cap = doc.add_paragraph()
        p_cap.alignment = WD_ALIGN_PARAGRAPH.CENTER
        p_cap.paragraph_format.space_before = Pt(0)
        p_cap.paragraph_format.space_after = Pt(12)
        run_cap = p_cap.add_run(f"Gambar: {caption_text}")
        run_cap.font.name = "Segoe UI"
        run_cap.font.size = Pt(9)
        run_cap.font.italic = True
        run_cap.font.color.rgb = RGBColor(100, 116, 139)
    else:
        p_err = doc.add_paragraph(f"[Gambar tidak ditemukan: {os.path.basename(img_path)}]")
        p_err.paragraph_format.space_after = Pt(6)

def build_document():
    doc = Document()

    # Page Margins (Normal 1 inch / 2.54 cm)
    for section in doc.sections:
        section.top_margin = Inches(1)
        section.bottom_margin = Inches(1)
        section.left_margin = Inches(1)
        section.right_margin = Inches(1)
        
        # Header & Footer
        header = section.header
        p_hdr = header.paragraphs[0]
        p_hdr.alignment = WD_ALIGN_PARAGRAPH.RIGHT
        r_hdr = p_hdr.add_run("OPERA DIGITAL — BUKU PANDUAN PENGGUNA (USER MANUAL)")
        r_hdr.font.name = "Segoe UI"
        r_hdr.font.size = Pt(8.5)
        r_hdr.font.color.rgb = RGBColor(148, 163, 184)
        
        footer = section.footer
        p_ftr = footer.paragraphs[0]
        p_ftr.alignment = WD_ALIGN_PARAGRAPH.RIGHT
        r_ftr = p_ftr.add_run("Sistem Terpadu Perencanaan & Monitoring Evaluasi Program • Halaman ")
        r_ftr.font.name = "Segoe UI"
        r_ftr.font.size = Pt(8.5)
        r_ftr.font.color.rgb = RGBColor(148, 163, 184)

    # Base Style
    normal_style = doc.styles['Normal']
    normal_style.font.name = 'Segoe UI'
    normal_style.font.size = Pt(10)
    normal_style.font.color.rgb = RGBColor(30, 41, 59)
    normal_style.paragraph_format.line_spacing = 1.15
    normal_style.paragraph_format.space_after = Pt(6)

    screenshot_dir = r"C:\xampp\htdocs\opera_digital\manual_book_assets\screenshots"

    # ==========================================
    # COVER PAGE
    # ==========================================
    p_cov_top = doc.add_paragraph()
    p_cov_top.paragraph_format.space_before = Pt(40)
    
    p_title = doc.add_paragraph()
    p_title.alignment = WD_ALIGN_PARAGRAPH.CENTER
    r_t1 = p_title.add_run("BUKU PANDUAN PENGGUNA\n(USER MANUAL BOOK)\n\n")
    r_t1.font.size = Pt(24)
    r_t1.font.bold = True
    r_t1.font.name = "Segoe UI Semibold"
    r_t1.font.color.rgb = RGBColor(30, 58, 138)

    r_t2 = p_title.add_run("SISTEM OPERA DIGITAL\n")
    r_t2.font.size = Pt(20)
    r_t2.font.bold = True
    r_t2.font.name = "Segoe UI"
    r_t2.font.color.rgb = RGBColor(2, 132, 199)

    r_t3 = p_title.add_run("Optimalisasi Perencanaan dan Monitoring Evaluasi Program Berbasis Digital\n")
    r_t3.font.size = Pt(12)
    r_t3.font.italic = True
    r_t3.font.name = "Segoe UI"
    r_t3.font.color.rgb = RGBColor(100, 116, 139)

    doc.add_paragraph().paragraph_format.space_after = Pt(15)

    # Cover Image (Dashboard or Login preview)
    dash_img = os.path.join(screenshot_dir, "02_dashboard_utama.png")
    if os.path.exists(dash_img):
        p_cov_img = doc.add_paragraph()
        p_cov_img.alignment = WD_ALIGN_PARAGRAPH.CENTER
        p_cov_img.paragraph_format.space_after = Pt(25)
        p_cov_img.add_run().add_picture(dash_img, width=Inches(5.5))

    p_meta = doc.add_paragraph()
    p_meta.alignment = WD_ALIGN_PARAGRAPH.CENTER
    p_meta.paragraph_format.space_after = Pt(4)
    r_m = p_meta.add_run("PANDUAN OPERASIONAL LENGKAP PENGELOLAAN PAGU ANGGARAN,\nPEMETAAN REKENING, KONTRAK BARANG & JASA, REALISASI FISIK-KEUANGAN, DAN PELAPORAN")
    r_m.font.size = Pt(9.5)
    r_m.font.bold = True
    r_m.font.color.rgb = RGBColor(71, 85, 105)

    p_div = doc.add_paragraph()
    p_div.alignment = WD_ALIGN_PARAGRAPH.CENTER
    p_div.paragraph_format.space_before = Pt(20)
    r_div = p_div.add_run("____________________________________________________\n")
    r_div.font.color.rgb = RGBColor(203, 213, 225)

    p_auth = doc.add_paragraph()
    p_auth.alignment = WD_ALIGN_PARAGRAPH.CENTER
    r_auth = p_auth.add_run("Versi Sistem: 1.0 (Enterprise Release) | Tahun Anggaran: 2026\nTim Pengembang Sistem Terpadu OPERA DIGITAL\nPemerintah & Instansi Pengelola Anggaran")
    r_auth.font.size = Pt(9)
    r_auth.font.color.rgb = RGBColor(100, 116, 139)

    doc.add_page_break()

    # ==========================================
    # INFORMASI DOKUMEN & DAFTAR ISI
    # ==========================================
    add_heading_styled(doc, "INFORMASI DOKUMEN & KONTROL VERSI", level=1)
    
    t_doc = doc.add_table(rows=6, cols=2)
    t_doc.alignment = WD_TABLE_ALIGNMENT.CENTER
    set_table_borders(t_doc)
    doc_props = [
        ("Nama Dokumen", "Buku Panduan Pengguna (User Manual Book) OPERA DIGITAL"),
        ("Nama Aplikasi", "OPERA DIGITAL (Optimalisasi Perencanaan & Monitoring Evaluasi Program)"),
        ("Teknologi Platform", "Laravel 12, PHP 8.2+, MySQL / MariaDB, Bootstrap 5.3"),
        ("Target Pengguna", "Administrator Sistem, Pejabat Pelaksana Teknis Kegiatan (PPTK), Operator Anggaran Belanja, Pimpinan/Auditor"),
        ("Status Rilis", "Official Production User Manual"),
        ("Hak Cipta", "© 2026 Tim Pengembang OPERA DIGITAL. Hak Cipta Dilindungi.")
    ]
    for i, (k, v) in enumerate(doc_props):
        c0 = t_doc.cell(i, 0)
        c1 = t_doc.cell(i, 1)
        c0.width = Inches(2.2)
        c1.width = Inches(4.3)
        set_cell_background(c0, "F8FAFC")
        set_cell_margins(c0, top=80, bottom=80, left=120, right=120)
        set_cell_margins(c1, top=80, bottom=80, left=120, right=120)
        p0 = c0.paragraphs[0]
        r0 = p0.add_run(k)
        r0.bold = True
        r0.font.size = Pt(9.5)
        p1 = c1.paragraphs[0]
        r1 = p1.add_run(v)
        r1.font.size = Pt(9.5)

    doc.add_paragraph().paragraph_format.space_after = Pt(12)

    add_heading_styled(doc, "RINGKASAN STRUKTUR BUKU PANDUAN", level=2)
    p_toc = doc.add_paragraph(
        "Buku manual ini disusun secara sistematis dan komprehensif ke dalam 7 (tujuh) bab utama berikut:\n"
        "• BAB I : Pendahuluan, Arsitektur Sistem, dan Matriks Hak Akses Pengguna\n"
        "• BAB II : Memulai Aplikasi, Autentikasi Login, Dashboard Analitik, dan Navigasi Menu\n"
        "• BAB III : Panduan Modul Master Data (Profil, User, PPTK, Mapping Rekening, Rekening Belanja, PAGU, Rekanan, Bank)\n"
        "• BAB IV : Panduan Modul Transaksi Operasional (Kontrak/SPK Barang Jasa, Realisasi Fisik-Keuangan, Pergeseran Pagu)\n"
        "• BAB V : Panduan Pusat Laporan & Ekspor Data (PDF, Excel, Print View)\n"
        "• BAB VI : Standar Operasional Prosedur (SOP) Alur Transaksi Pengadaan & Anggaran\n"
        "• BAB VII : Panduan Penanganan Kendala (Troubleshooting) & Pertanyaan Umum (FAQ)"
    )
    p_toc.paragraph_format.space_after = Pt(14)

    doc.add_page_break()

    # ==========================================
    # BAB I: PENDAHULUAN
    # ==========================================
    add_heading_styled(doc, "BAB I : PENDAHULUAN", level=1)

    add_heading_styled(doc, "1.1 Latar Belakang & Deskripsi Sistem", level=2)
    doc.add_paragraph(
        "OPERA DIGITAL (Optimalisasi Perencanaan dan Monitoring Evaluasi Program Berbasis Digital) "
        "merupakan sistem informasi terpadu yang dirancang khusus untuk mengelola, mengendalikan, dan memantau "
        "seluruh siklus anggaran belanja pemerintah maupun instansi swasta secara transparan, akuntabel, dan real-time."
    )
    doc.add_paragraph(
        "Dalam tata kelola anggaran tradisional, sering kali terjadi kendala ketidaksesuaian antara realisasi fisik pekerjaan "
        "dengan serapan keuangan, kesulitan pemantauan sisa pagu anggaran per rekening belanja, risiko duplikasi nomor kontrak kerja (SPK), "
        "serta keterlambatan pencatatan permasalahan di lapangan. OPERA DIGITAL hadir sebagai solusi menyeluruh yang mengintegrasikan "
        "mulai dari penetapan alokasi PAGU DPA, pemetaan rekening ke PPTK & Operator, penerbitan Kontrak/SPK dengan auto-numbering, "
        "pencatatan realisasi pencairan (SP2D/SPM/BKU), hingga monitoring deviasi capaian secara visual."
    )

    add_heading_styled(doc, "1.2 Tujuan & Manfaat Utama", level=2)
    doc.add_paragraph(
        "Tujuan utama implementasi aplikasi OPERA DIGITAL antara lain:\n"
        "1. Memberikan transparansi real-time atas sisa anggaran pagu pada setiap kode rekening belanja.\n"
        "2. Mengotomatisasi penomoran Kontrak / Surat Perintah Kerja (SPK) dengan format dinamis dan penomoran Romawi bulanan yang rapi.\n"
        "3. Memastikan keselarasan antara progres fisik lapangan (0 - 100%) dengan pencairan keuangan belanja.\n"
        "4. Memberikan sistem peringatan dini (Early Warning System) saat nilai kontrak atau realisasi melebihi batas pagu tersedia.\n"
        "5. Menyediakan rekam jejak audit (Audit Trail Log) atas setiap pemetaan rekening dan mutasi pergeseran pagu anggaran."
    )

    add_heading_styled(doc, "1.3 Matriks Peran & Hak Akses Pengguna (User Roles)", level=2)
    doc.add_paragraph(
        "Aplikasi OPERA DIGITAL menerapkan pembagian hak akses bertingkat berbasis peran (Role-Based Access Control) "
        "untuk menjamin keamanan dan akuntabilitas data:"
    )

    t_role = doc.add_table(rows=10, cols=3)
    t_role.alignment = WD_TABLE_ALIGNMENT.CENTER
    set_table_borders(t_role)
    
    role_headers = ["Fitur / Modul Aplikasi", "Administrator", "Operator Anggaran"]
    for j, h in enumerate(role_headers):
        c = t_role.cell(0, j)
        set_cell_background(c, "1E3A8A")
        set_cell_margins(c, top=100, bottom=100, left=120, right=120)
        p = c.paragraphs[0]
        p.alignment = WD_ALIGN_PARAGRAPH.CENTER
        r = p.add_run(h)
        r.bold = True
        r.font.size = Pt(9.5)
        r.font.color.rgb = RGBColor(255, 255, 255)

    role_data = [
        ("Dashboard Statistik & Grafik Serapan", "Akses Penuh (Seluruh Dinas)", "Akses Rekening Ter-Mapping"),
        ("Profil Instansi & Pengaturan Dinas", "Kelola Penuh (CRUD)", "Lihat Saja"),
        ("Manajemen Pengguna & Hak Akses User", "Kelola Penuh (CRUD)", "Tidak Memiliki Akses"),
        ("Master PPTK, Rekening & Kategori", "Kelola Penuh (CRUD)", "Tidak Memiliki Akses"),
        ("Master Mapping Rekening (PPTK & Operator)", "Kelola Penuh + Riwayat Audit", "Tidak Memiliki Akses"),
        ("Master PAGU Anggaran DPA", "Kelola Penuh + Histori", "Lihat Saja"),
        ("Master Rekanan (Vendor) & Bank", "Kelola Penuh (CRUD)", "Kelola Penuh (CRUD)"),
        ("Transaksi Kontrak / SPK Pengadaan", "Akses Seluruh Rekening", "Akses Rekening Ter-Mapping"),
        ("Transaksi Realisasi Anggaran (SP2D)", "Akses Seluruh Rekening", "Akses Rekening Ter-Mapping"),
    ]

    for i, row in enumerate(role_data):
        c0 = t_role.cell(i+1, 0)
        c1 = t_role.cell(i+1, 1)
        c2 = t_role.cell(i+1, 2)
        c0.width = Inches(2.7)
        c1.width = Inches(2.0)
        c2.width = Inches(2.0)
        bg = "F8FAFC" if i % 2 == 1 else "FFFFFF"
        for c in (c0, c1, c2):
            set_cell_background(c, bg)
            set_cell_margins(c, top=80, bottom=80, left=100, right=100)
        c0.paragraphs[0].add_run(row[0]).font.size = Pt(9)
        c1.paragraphs[0].add_run(row[1]).font.size = Pt(9)
        c2.paragraphs[0].add_run(row[2]).font.size = Pt(9)

    doc.add_paragraph().paragraph_format.space_after = Pt(10)

    add_heading_styled(doc, "1.4 Prasyarat Sistem & Rekomendasi Perangkat", level=2)
    doc.add_paragraph(
        "Untuk menjalankan dan mengakses aplikasi OPERA DIGITAL dengan performa maksimal, disarankan menggunakan spesifikasi berikut:\n"
        "• Web Browser: Google Chrome (versi 110+), Microsoft Edge (versi 110+), atau Mozilla Firefox (versi 115+).\n"
        "• Resolusi Layar: Minimum 1366 x 768 piksel (Disarankan 1920 x 1080 piksel Full HD).\n"
        "• Koneksi Jaringan: Akses intranet / internet stabil dengan kecepatan minimum 5 Mbps.\n"
        "• Pembaca Dokumen: Adobe Acrobat Reader atau software pembaca file PDF untuk melihat hasil ekspor berkas."
    )

    doc.add_page_break()

    # ==========================================
    # BAB II: MEMULAI APLIKASI
    # ==========================================
    add_heading_styled(doc, "BAB II : MEMULAI APLIKASI & NAVIGASI", level=1)

    add_heading_styled(doc, "2.1 Mengakses Aplikasi & Halaman Login", level=2)
    doc.add_paragraph(
        "Buka web browser dan masukkan alamat URL aplikasi OPERA DIGITAL (misalnya: http://localhost/opera_digital/public "
        "atau alamat domain server instansi Anda). Sistem akan secara otomatis mengarahkan ke Halaman Login."
    )

    add_image_with_caption(doc, os.path.join(screenshot_dir, "01_halaman_login.png"), "Antarmuka Halaman Login OPERA DIGITAL")

    doc.add_paragraph(
        "Langkah-langkah Masuk ke Sistem:\n"
        "1. Masukkan alamat Email yang telah terdaftar pada kolom 'Email Address'.\n"
        "2. Masukkan Kata Sandi (Password) pada kolom 'Password'.\n"
        "3. Klik tombol 'Sign In' untuk memproses autentikasi ke dalam sistem."
    )

    add_callout_box(doc, "Kredensial Default Sistem (Akun Awal)", 
                    "• Akun Administrator: admin@opera.digital / password\n"
                    "• Akun Operator: operator@opera.digital / password\n"
                    "Disarankan untuk segera mengubah kata sandi default setelah login pertama kali demi keamanan sistem.", 
                    box_type="tip")

    add_heading_styled(doc, "2.2 Dashboard Analitik Utama", level=2)
    doc.add_paragraph(
        "Setelah proses login berhasil, pengguna akan langsung diarahkan ke Dashboard Utama. Dashboard ini dirancang secara interaktif "
        "untuk menyajikan visualisasi data eksekutif mengenai serapan belanja, total pagu anggaran, sisa saldo anggaran, persentase fisik, "
        "serta grafik tren serapan anggaran tahun berjalan."
    )

    add_image_with_caption(doc, os.path.join(screenshot_dir, "02_dashboard_utama.png"), "Tampilan Dashboard Analitik & Statistik Serapan Anggaran")

    doc.add_paragraph(
        "Komponen Utama pada Dashboard:\n"
        "1. Kartu Ringkasan Finansial (KPI Cards): Menampilkan Total Alokasi Pagu, Total Nilai Kontrak Terbit, Total Realisasi Pencairan, dan Sisa Pagu Bebas.\n"
        "2. Indikator Kinerja Fisik vs Keuangan: Membandingkan rata-rata capaian fisik pekerjaan terhadap persentase realisasi anggaran.\n"
        "3. Grafik Visualisasi Realisasi Bulanan: Grafik batang/garis interaktif yang menunjukkan serapan per bulan/triwulan.\n"
        "4. Tabel Kontrak & Realisasi Terkini: Menampilkan daftar transaksi pengadaan terbaru yang memerlukan perhatian."
    )

    add_heading_styled(doc, "2.3 Navigasi Menu & Pengaturan Akun", level=2)
    doc.add_paragraph(
        "Sistem navigasi terletak pada Sidebar kiri dan Header atas:\n"
        "• Sidebar Kiri: Berisi kelompok menu 'Dashboard', 'Master Data', 'Transaksi', dan 'Laporan'.\n"
        "• Header Kanan Atas: Menampilkan identitas pengguna yang sedang login dan tombol menu profil untuk ganti password serta Logout aman."
    )

    doc.add_page_break()

    # ==========================================
    # BAB III: MODUL MASTER DATA
    # ==========================================
    add_heading_styled(doc, "BAB III : PANDUAN PENGGUNAAN MASTER DATA", level=1)
    doc.add_paragraph(
        "Modul Master Data berfungsi sebagai fondasi konfigurasi dan referensi seluruh data transaksi di dalam sistem. "
        "Modul ini hanya dapat dikelola secara penuh oleh pengguna dengan hak akses Administrator."
    )

    add_heading_styled(doc, "3.1 Profil Instansi / Perusahaan", level=2)
    doc.add_paragraph(
        "Menu ini digunakan untuk mengatur informasi identitas instansi, nama dinas/badan, alamat, nomor kontak, nama pimpinan, "
        "serta NIP pimpinan. Data ini akan otomatis digunakan pada kop surat dan lembar pengesahan cetak dokumen SPK dan laporan resmi."
    )
    add_image_with_caption(doc, os.path.join(screenshot_dir, "03_master_profil_instansi.png"), "Formulir Pengaturan Profil Instansi & Kepala Dinas")

    add_heading_styled(doc, "3.2 Manajemen Pengguna (User Management)", level=2)
    doc.add_paragraph(
        "Administrator dapat menambah, mengedit, mengaktifkan/menonaktifkan, serta mereset kata sandi akun pengguna (Admin dan Operator)."
    )
    add_image_with_caption(doc, os.path.join(screenshot_dir, "04_master_pengguna_user.png"), "Daftar Akun Pengguna dan Manajemen Peran")

    add_heading_styled(doc, "3.3 Master PPTK (Pejabat Pelaksana Teknis Kegiatan)", level=2)
    doc.add_paragraph(
        "Modul untuk mencatat seluruh daftar Pejabat Pelaksana Teknis Kegiatan (PPTK) beserta NIP dan jabatan kedinasan. "
        "Data PPTK nantinya akan ditautkan pada rekening belanja dan dokumen pengadaan barang/jasa."
    )
    add_image_with_caption(doc, os.path.join(screenshot_dir, "05_master_pptk.png"), "Daftar Master Data PPTK dan Formulir Registrasi")

    add_heading_styled(doc, "3.4 Master Pemetaan Rekening Belanja (Mapping PPTK & Operator)", level=2)
    doc.add_paragraph(
        "Fitur unggulan OPERA DIGITAL untuk membagi wewenang rekening belanja kepada masing-masing PPTK dan Operator Anggaran. "
        "Dilengkapi fitur pencarian instan, tombol 'Pilih Semua', penyimpanan otomatis (Live Save), dan log riwayat perubahan (Audit Trail)."
    )
    add_image_with_caption(doc, os.path.join(screenshot_dir, "06_master_mapping_rekening.png"), "Antarmuka Pemetaan Rekening Belanja ke PPTK & Operator")

    add_callout_box(doc, "Fitur Live Save & Riwayat Audit Mapping", 
                    "Setiap kali kotak centang rekening diubah, sistem secara otomatis menyimpan perubahan tanpa perlu menekan tombol simpan manual. "
                    "Seluruh riwayat siapa yang mengubah, kapan diubah, dan snapshot daftar rekening tersimpan pada tab 'Riwayat Log Perubahan'.", 
                    box_type="info")

    add_heading_styled(doc, "3.5 Master Kategori Rekening & Rekening Belanja", level=2)
    doc.add_paragraph(
        "Struktur kode akun belanja diatur dalam dua tingkatan: Kategori Rekening (misal: Belanja Barang dan Jasa, Belanja Modal) "
        "dan Rekening Belanja spesifik (misal: Belanja Alat Tulis Kantor, Belanja Pemeliharaan Jaringan)."
    )
    add_image_with_caption(doc, os.path.join(screenshot_dir, "07_master_kategori_rekening.png"), "Daftar Kategori Rekening Belanja")
    add_image_with_caption(doc, os.path.join(screenshot_dir, "08_master_rekening_belanja.png"), "Daftar Master Kode Rekening Belanja")

    add_heading_styled(doc, "3.6 Master PAGU Anggaran (DPA) & Histori Realisasi", level=2)
    doc.add_paragraph(
        "Menu penetapan alokasi anggaran DPA per rekening belanja berdasarkan Tahun Anggaran. Sistem secara otomatis menampilkan "
        "jumlah pagu awal, total realisasi terserap, dan sisa saldo anggaran secara live."
    )
    add_image_with_caption(doc, os.path.join(screenshot_dir, "09_master_pagu_anggaran.png"), "Daftar Alokasi PAGU Anggaran DPA per Tahun")

    add_heading_styled(doc, "3.7 Master Rekanan (Vendor) & Bank Pencairan", level=2)
    doc.add_paragraph(
        "Digunakan untuk menyimpan direktori rekanan/pihak ketiga pelaksana pekerjaan (Nama Perusahaan, Pimpinan, NPWP, Nomor Rekening, Bank) "
        "serta master data perbankan yang digunakan untuk transaksi pembayaran."
    )
    add_image_with_caption(doc, os.path.join(screenshot_dir, "10_master_rekanan_vendor.png"), "Daftar Rekanan / Penyedia Jasa")
    add_image_with_caption(doc, os.path.join(screenshot_dir, "11_master_bank.png"), "Daftar Master Bank Pembayaran")

    doc.add_page_break()

    # ==========================================
    # BAB IV: MODUL TRANSAKSI
    # ==========================================
    add_heading_styled(doc, "BAB IV : PANDUAN PENGGUNAAN TRANSAKSI OPERASIONAL", level=1)
    doc.add_paragraph(
        "Modul Transaksi merupakan inti dari aktivitas operasional harian, mencakup penerbitan kontrak pengadaan barang/jasa, "
        "pencatatan realisasi keuangan & fisik, serta pergeseran anggaran pagu."
    )

    add_heading_styled(doc, "4.1 Manajemen Kontrak / SPK Pengadaan Barang & Jasa", level=2)
    doc.add_paragraph(
        "Menu ini menampilkan seluruh daftar kontrak/SPK yang telah diterbitkan, status pengerjaan (Berjalan / Selesai), "
        "nilai kontrak, serta opsi cetak dokumen SPK resmi."
    )
    add_image_with_caption(doc, os.path.join(screenshot_dir, "12_transaksi_kontrak_list.png"), "Daftar Kontrak / SPK Pengadaan Barang & Jasa")

    add_heading_styled(doc, "4.2 Formulir Pembuatan Kontrak Baru (SPK)", level=2)
    doc.add_paragraph(
        "Langkah-langkah pembuatan Kontrak / SPK baru:\n"
        "1. Klik tombol '+ Tambah Kontrak' pada halaman daftar kontrak.\n"
        "2. Pilih Rekening Belanja sumber dana. Sistem akan menampilkan Info Box Sisa Pagu Anggaran secara real-time.\n"
        "3. Tentukan Tanggal Kontrak. Nomor kontrak akan ter-generate otomatis dengan kode romawi bulan dinamis.\n"
        "4. Pilih Mode Rekanan: Pilih dari Master Database atau Tulis Manual (dengan opsi simpan otomatis ke master).\n"
        "5. Masukkan Uraian Pekerjaan, Nilai Kontrak (Rp), dan Jangka Waktu Pelaksanaan.\n"
        "6. Klik tombol 'Simpan Kontrak'."
    )
    add_image_with_caption(doc, os.path.join(screenshot_dir, "13_transaksi_kontrak_form.png"), "Formulir Pembuatan Kontrak Baru & Auto-Numbering SPK")

    add_callout_box(doc, "Validasi Early Warning Batas Pagu", 
                    "Jika Nilai Kontrak yang diinput melebihi Sisa Pagu Anggaran pada rekening terkait, sistem akan menolak penyimpanan "
                    "dan memunculkan pesan peringatan batas pagu terlampaui. Hal ini mencegah terjadinya over-budget.", 
                    box_type="warning")

    add_heading_styled(doc, "4.3 Manajemen Realisasi Anggaran (SP2D / SPM / BKU)", level=2)
    doc.add_paragraph(
        "Modul untuk mencatat pencairan dana belanja, mengaitkan dengan kontrak terkait atau belanja non-kontrak, "
        "memantau persentase progres fisik pekerjaan, serta mendokumentasikan bukti pencairan."
    )
    add_image_with_caption(doc, os.path.join(screenshot_dir, "14_transaksi_realisasi_list.png"), "Daftar Transaksi Realisasi Anggaran & Capaian Fisik")

    add_heading_styled(doc, "4.4 Formulir Input Realisasi Anggaran & Klasifikasi Kendala", level=2)
    doc.add_paragraph(
        "Langkah-langkah penginputan Realisasi Anggaran:\n"
        "1. Klik tombol '+ Tambah Realisasi'.\n"
        "2. Pilih Kontrak yang akan dicairkan (atau pilih Belanja Langsung/Non-Kontrak).\n"
        "3. Masukkan Nomor Dokumen SP2D / SPM / BKU dan Tanggal Realisasi.\n"
        "4. Masukkan Nominal Realisasi Keuangan (Rp) dan Realisasi Fisik (0 - 100%).\n"
        "5. Unggah Berkas Bukti (PDF/JPG/PNG seperti BAST atau SP2D).\n"
        "6. Jika terdapat kendala di lapangan, pilih Kategori Permasalahan (Fisik, Dokumen, Lambat, Anggaran, Kontrak, Penyedia) serta uraikan solusi tindak lanjutnya.\n"
        "7. Klik tombol 'Simpan Realisasi'."
    )
    add_image_with_caption(doc, os.path.join(screenshot_dir, "15_transaksi_realisasi_form.png"), "Formulir Pencatatan Realisasi Keuangan, Fisik %, & Klasifikasi Masalah")

    add_heading_styled(doc, "4.5 Manajemen Pergeseran PAGU Anggaran", level=2)
    doc.add_paragraph(
        "Jika terjadi perubahan alokasi atau pergeseran anggaran antar rekening dalam DPA Perubahan, Administrator dapat merekam "
        "mutasi pergeseran pagu secara tertib dan mencetak Berita Acara Pergeseran resmi."
    )
    add_image_with_caption(doc, os.path.join(screenshot_dir, "16_transaksi_pergeseran_pagu_list.png"), "Daftar Riwayat Pergeseran PAGU Anggaran")
    add_image_with_caption(doc, os.path.join(screenshot_dir, "17_transaksi_pergeseran_pagu_form.png"), "Formulir Input Mutasi Pergeseran Pagu Anggaran")

    doc.add_page_break()

    # ==========================================
    # BAB V: PUSAT LAPORAN & EKSPOR
    # ==========================================
    add_heading_styled(doc, "BAB V : PUSAT LAPORAN & EKSPOR DATA", level=1)
    doc.add_paragraph(
        "Modul Laporan menyediakan ringkasan eksekutif dan rekapitulasi data komprehensif yang siap diekspor ke berbagai format "
        "untuk kebutuhan pelaporan kedinasan, audit BPK/Inspektorat, dan evaluasi pimpinan."
    )

    add_heading_styled(doc, "5.1 Pusat Laporan Eksekutif", level=2)
    doc.add_paragraph(
        "Menu induk laporan yang menyediakan akses cepat ke 3 (tiga) kategori laporan utama:"
    )
    add_image_with_caption(doc, os.path.join(screenshot_dir, "18_pusat_laporan.png"), "Halaman Pusat Laporan Eksekutif OPERA DIGITAL")

    add_heading_styled(doc, "5.2 Laporan Realisasi Anggaran & Sisa Belanja", level=2)
    doc.add_paragraph(
        "Menampilkan rekapitulasi realisasi per rekening belanja, serapan nominal, persentase keuangan vs fisik, "
        "dan sisa anggaran. Dilengkapi filter Tahun Anggaran, PPTK, dan Kategori Rekening."
    )
    add_image_with_caption(doc, os.path.join(screenshot_dir, "19_laporan_realisasi_anggaran.png"), "Laporan Realisasi Anggaran dan Sisa Saldo Belanja")

    add_heading_styled(doc, "5.3 Laporan Status Kontrak (Selesai & Berjalan)", level=2)
    doc.add_paragraph(
        "Rekapitulasi seluruh kontrak pengadaan barang dan jasa, nilai kontrak, nama rekanan pelaksana, sisa pembayaran, "
        "serta status penyelesaian pekerjaan."
    )
    add_image_with_caption(doc, os.path.join(screenshot_dir, "20_laporan_kontrak_pengadaan.png"), "Laporan Rekapitulasi Kontrak Pengadaan Barang & Jasa")

    add_heading_styled(doc, "5.4 Laporan Riwayat Pergeseran PAGU", level=2)
    doc.add_paragraph(
        "Dokumentasi lengkap seluruh riwayat penambahan atau pengurangan pagu per rekening anggaran beserta dasar nomor dokumen surat/perbup/perda."
    )
    add_image_with_caption(doc, os.path.join(screenshot_dir, "21_laporan_pergeseran_pagu.png"), "Laporan Riwayat Mutasi Pergeseran PAGU")

    add_heading_styled(doc, "5.5 Prosedur Ekspor Dokumen ke Format PDF, Excel, dan Cetak Langsung", level=2)
    doc.add_paragraph(
        "Pada setiap halaman laporan, tersedia tombol aksi ekspor:\n"
        "1. Tombol 'Export PDF': Menghasilkan dokumen laporan format PDF siap cetak lengkap dengan Kop Surat dan Tanda Tangan Pimpinan.\n"
        "2. Tombol 'Export Excel': Mengunduh data mentah ke dalam format spreadsheet (.xlsx) untuk analisis statistik lebih lanjut.\n"
        "3. Tombol 'Print View': Membuka tampilan cetak bersih yang teroptimasi untuk printer fisik."
    )

    doc.add_page_break()

    # ==========================================
    # BAB VI: SOP TRANSAKSI
    # ==========================================
    add_heading_styled(doc, "BAB VI : STANDAR OPERASIONAL PROSEDUR (SOP)", level=1)
    doc.add_paragraph(
        "Untuk memastikan integritas data dan kelancaran operasional, seluruh pengguna wajib mematuhi alur Standar Operasional Prosedur (SOP) berikut:"
    )

    add_heading_styled(doc, "6.1 SOP Siklus Anggaran & Transaksi", level=2)
    doc.add_paragraph(
        "Tahapan Operasional Baku:\n"
        "1. Tahap 1 (Awal Tahun Anggaran): Administrator menginput Master Data (Bank, Rekanan, PPTK, Rekening Belanja) dan menetapkan PAGU Anggaran DPA.\n"
        "2. Tahap 2 (Pemetaan Wewenang): Administrator memetakan rekening belanja ke masing-masing PPTK dan Operator penanggung jawab.\n"
        "3. Tahap 3 (Penerbitan Kontrak/SPK): Operator/Admin menerbitkan Kontrak Pengadaan Barang & Jasa dengan memastikan nilai tidak melampaui sisa pagu.\n"
        "4. Tahap 4 (Pelaksanaan & Pencairan): Setelah BAST ditandatangani, Operator merekam Realisasi (SP2D), mengunggah berkas bukti, dan mengisi progres fisik %.\n"
        "5. Tahap 5 (Monitoring & Evaluasi): Pimpinan dan PPTK memantau serapan melalui Dashboard dan mencetak Laporan Rekapitulasi berkala."
    )

    add_callout_box(doc, "Prinsip Zero Over-Budget", 
                    "Sistem tidak akan mengizinkan pencairan atau pembuatan kontrak yang melebihi pagu yang tersedia. "
                    "Jika terjadi kekurangan alokasi, lakukan proses Pergeseran Pagu terlebih dahulu melalui persetujuan Administrator.", 
                    box_type="important")

    doc.add_page_break()

    # ==========================================
    # BAB VII: TROUBLESHOOTING & FAQ
    # ==========================================
    add_heading_styled(doc, "BAB VII : PANDUAN PENANGANAN MASALAH & FAQ", level=1)

    add_heading_styled(doc, "7.1 Pertanyaan Sering Diajukan (FAQ)", level=2)
    faqs = [
        ("Q: Mengapa rekening belanja tertentu tidak muncul saat saya membuat Kontrak/Realisasi?",
         "A: Pastikan akun Operator Anda telah dimapping ke rekening belanja tersebut oleh Administrator pada menu 'Master Mapping Rekening'."),
        ("Q: Apa yang harus dilakukan jika muncul notifikasi 'Nilai Kontrak Melebihi Sisa Pagu'?",
         "A: Periksa kembali sisa pagu pada rekening tersebut. Kurangi nilai kontrak atau mintalah Administrator melakukan pergeseran pagu anggaran."),
        ("Q: Apakah nomor kontrak bisa disesuaikan secara manual?",
         "A: Sistem secara otomatis menghasilkan nomor kontrak terstandar saat tanggal dipilih. Namun jika diperlukan penyesuaian khusus, nomor dapat diedit sebelum disimpan."),
        ("Q: Format berkas apa saja yang didukung untuk upload bukti realisasi?",
         "A: Sistem mendukung format PDF, JPG, JPEG, dan PNG dengan ukuran file maksimal 5 MB per dokumen."),
        ("Q: Bagaimana cara mengganti kata sandi akun saya?",
         "A: Klik pada nama pengguna di pojok kanan atas, pilih menu 'Ganti Password', masukkan kata sandi baru, dan klik Simpan.")
    ]

    for q, a in faqs:
        p_q = doc.add_paragraph()
        r_q = p_q.add_run(q)
        r_q.bold = True
        r_q.font.color.rgb = RGBColor(30, 58, 138)
        p_q.paragraph_format.space_before = Pt(4)
        p_q.paragraph_format.space_after = Pt(2)

        p_a = doc.add_paragraph()
        r_a = p_a.add_run(a)
        r_a.font.color.rgb = RGBColor(51, 65, 85)
        p_a.paragraph_format.space_before = Pt(0)
        p_a.paragraph_format.space_after = Pt(8)

    add_heading_styled(doc, "7.2 Kontak Bantuan Teknis", level=2)
    doc.add_paragraph(
        "Jika mengalami kendala teknis di luar panduan ini, silakan menghubungi Helpdesk Administrator Sistem:\n"
        "• Unit Layanan: Tim Pengembang & Helpdesk OPERA DIGITAL\n"
        "• Email Dukungan: support@opera.digital\n"
        "• Jam Layanan: Hari Kerja Senin - Jumat, 08:00 - 16:00 WIB"
    )

    doc.add_paragraph().paragraph_format.space_before = Pt(30)
    p_clos = doc.add_paragraph()
    p_clos.alignment = WD_ALIGN_PARAGRAPH.CENTER
    r_c = p_clos.add_run("— Dokumen Panduan Resmi OPERA DIGITAL —\nOptimalisasi Perencanaan dan Monitoring Evaluasi Program Berbasis Digital")
    r_c.font.size = Pt(9)
    r_c.font.italic = True
    r_c.font.color.rgb = RGBColor(148, 163, 184)

    # Save document
    output_path = r"C:\xampp\htdocs\opera_digital\MANUAL_BOOK_OPERA_DIGITAL.docx"
    doc.save(output_path)
    print(f"Manual book successfully generated at: {output_path}")

    # Also save a copy inside public directory for direct browser download
    public_copy_path = r"C:\xampp\htdocs\opera_digital\public\MANUAL_BOOK_OPERA_DIGITAL.docx"
    doc.save(public_copy_path)
    print(f"Public downloadable copy saved at: {public_copy_path}")

if __name__ == "__main__":
    build_document()
