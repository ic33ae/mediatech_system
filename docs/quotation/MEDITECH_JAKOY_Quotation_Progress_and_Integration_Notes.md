# MEDITECH --- JAKOY Quotation Progress & Integration Notes

**Dokumen:** Catatan progres, ruang lingkup kontribusi, batasan, dan
pekerjaan integrasi\
**Kontributor:** JAKOY\
**Branch kerja:** `feat/jakoy-quotation`\
**Baseline yang pernah diaudit:**
`d94d26b9baa3a8df472f59db17358c6d74454a4c`\
**Tanggal catatan:** 30 November 2026

------------------------------------------------------------------------

## 1. Tujuan Dokumen

Dokumen ini menjelaskan perubahan yang telah dikerjakan pada modul
**Quotation** MEDITECH, hasil verifikasi yang sudah dilakukan, batasan
yang masih ada, serta pekerjaan integrasi yang perlu ditangani bersama
oleh tim.

Fokus kontribusi JAKOY pada tahap ini adalah menyelesaikan dan
mengirimkan progres modul Quotation melalui branch fitur tersendiri.
Integrasi lintas modul yang belum selesai **tidak dianggap sebagai
bagian yang sudah tuntas** dan dicatat sebagai pekerjaan lanjutan.

Dokumen ini bukan pernyataan bahwa seluruh alur transaksi MEDITECH telah
selesai atau siap digunakan di production.

## 2. Ringkasan Status

### 2.1 Ruang lingkup yang sudah dikerjakan

-   Pengelolaan Quotation: Create, Edit, Detail, daftar, pencarian,
    filter, pagination, ekspor/cetak yang tersedia pada source.
-   Pengelolaan Draft Quotation melalui Trash dengan mekanisme soft
    delete dan Recover.
-   Perbaikan interaksi item pada form Create/Edit.
-   Dukungan item dari katalog dan item manual untuk barang maupun jasa.
-   Aturan harga, perhitungan nominal desimal, snapshot transaksi, dan
    format tampilan nominal.
-   Persiapan kompatibilitas item manual pada struktur Quotation dan
    Sales Order.
-   Penyesuaian konversi Quotation yang disetujui menjadi Sales Order.
-   Penambahan tes fitur dan tes browser untuk bagian yang dikerjakan.

### 2.2 Hal yang belum boleh dianggap selesai

-   Pengujian PHPUnit end-to-end belum dijalankan karena isolasi
    database testing belum aman.
-   Migration baru belum dibuktikan berjalan pada database target.
-   Customer Quick Create dengan generator `customer_code` resmi Master
    Data belum selesai.
-   Penulisan Invoice produksi yang mengambil snapshot dari Sales Order
    belum terverifikasi.
-   Integrasi item manual dengan Inventory/Goods Issue belum selesai.
-   Pengaturan tarif pajak 12% dan pembatasan role pengubahannya belum
    tuntas diverifikasi.
-   Alur Purchasing PO Supplier, penerimaan, Delivery Note, dan
    Warehouse merupakan pekerjaan integrasi/modul lanjutan, bukan bukti
    bahwa keseluruhan alur tersebut sudah selesai di branch Quotation.

## 3. Rincian Perubahan Quotation

### 3.1 Create dan Edit Quotation

Perbaikan yang sudah dikerjakan:

-   Form Create dan Edit dapat dimuat melalui halaman maupun modal.
-   Penambahan dan penghapusan baris item ditangani oleh modul
    JavaScript yang dimuat melalui Vite.
-   Baris item baru menggunakan indeks unik.
-   Baris terakhir tidak dapat dihapus agar form tetap memiliki minimal
    satu baris.
-   Pencarian produk mendukung SKU maupun nama produk dari katalog yang
    tersedia pada form.
-   Pemilihan produk mengisi data satuan dan harga jual.
-   Edit mempertahankan data item yang sudah tersimpan.
-   Memilih ulang produk yang sama tidak menimpa harga negosiasi yang
    sudah tersimpan.
-   Perpindahan mode katalog/manual mempertahankan harga yang sedang
    diinput selama form terbuka.
-   Produk lama yang sudah tidak aktif tetap dapat ditampilkan pada
    Edit; pengguna perlu mengganti atau menghapus item tersebut sebelum
    menyimpan jika validasi mengharuskannya.
-   Pencegahan respons modal lama menimpa modal yang lebih baru dan
    pencegahan handler ganda telah ditambahkan.

**Batas verifikasi:** interaksi browser diuji menggunakan Blade dan
bundle aktual dengan fixture/response sintetis. Pengujian tersebut bukan
bukti persistensi transaksi ke database.

### 3.2 Item katalog dan item manual

Form dan jalur penyimpanan telah disiapkan untuk empat kombinasi:

1.  Barang dari katalog.
2.  Jasa dari katalog.
3.  Barang manual.
4.  Jasa manual.

Item manual dapat diisi tanpa membuat Product/SKU palsu di Master
Product. Informasi item disimpan sebagai snapshot transaksi, termasuk
jenis item, nama, satuan, quantity, dan harga jual.

Ketentuan input yang telah diterapkan pada jalur Quotation:

-   Quantity berupa bilangan bulat positif dengan nilai minimum 1.
-   Nama dan satuan item manual wajib diisi.
-   Harga jual wajib diisi sebagai teks desimal yang tervalidasi.
-   `product_id` dapat bernilai `NULL` untuk item manual.
-   Kode produk snapshot dan biaya modal dapat bernilai `NULL` jika
    memang belum tersedia.
-   Item manual tidak otomatis membuat master produk baru.

**Batas integrasi:** item manual yang belum memiliki pemetaan Product
belum otomatis dapat diproses oleh operasi Inventory yang mensyaratkan
Product ID. Pemetaan tersebut harus ditangani pada integrasi
Warehouse/Inventory.

### 3.3 Customer pada Quotation

Pemilihan Customer katalog dan penyimpanan snapshot Customer tetap
dipertahankan.

Keputusan bisnis yang sudah disepakati: apabila Quick Create Customer
diimplementasikan, format `customer_code` harus mengikuti format resmi
Master Data dan memakai **satu generator bersama** antara Master Data
dan Quotation.

**Status:** Quick Create Customer belum selesai. Pada pemeriksaan source
sebelumnya, `CustomerController` masih berupa kerangka dan belum
ditemukan generator/service resmi yang dapat dipakai ulang. Jangan
membuat generator kode Customer kedua atau membuat Customer dengan kode
buatan sendiri.

Pekerjaan lanjutan harus menemukan atau membangun mekanisme resmi
bersama di Master Data terlebih dahulu, lalu menghubungkannya ke
Quotation.

### 3.4 Aturan finansial Quotation

Perubahan yang telah diterapkan pada jalur Quotation baru:

-   Diskon tidak disediakan sebagai input transaksi baru.
-   Biaya tambahan tidak disediakan sebagai input transaksi baru.
-   Request yang mencoba mengirim field finansial yang sudah dilarang
    harus ditolak oleh validasi.
-   Perhitungan subtotal, pajak, dan grand total menggunakan aritmetika
    desimal (`BigDecimal`), bukan konversi float untuk kalkulasi utama.
-   Harga dari API harus dikirim sebagai string desimal, misalnya
    `"1234567890123.45"`, bukan angka JSON.
-   Pembulatan menggunakan metode half-up dan nilai yang melebihi
    kapasitas kolom ditolak.
-   Formatter bersama digunakan agar nominal konsisten pada daftar,
    detail, modal detail, Trash, dan tampilan cetak yang terkait.
-   Snapshot transaksi final tidak boleh dihitung ulang hanya karena
    konfigurasi atau Master Data berubah.

**Catatan penting tarif pajak:** hasil audit terakhir masih menemukan
nilai 11% pada fallback `QuotationService`,
`CompanyDocumentSettingSeeder`, dan `QuotationSeeder`. Keputusan bisnis
terbaru adalah default 12%, dengan perubahan tarif dilakukan melalui
pengaturan aplikasi oleh role yang diizinkan. Ini merupakan **PR
konfigurasi/otorisasi yang harus ditindaklanjuti**, bukan sesuatu yang
boleh dianggap sudah selesai hanya karena field pajak pada form
Quotation bersifat read-only.

Role yang dimaksud dalam keputusan terakhir: - Super Admin - Manager -
Finance Manager/Director

Role lain tidak boleh mengubah tarif pajak. Implementasi
halaman/pengaturan dan otorisasi tersebut harus diverifikasi sebelum
dinyatakan selesai.

### 3.5 Biaya modal

Biaya modal tidak diambil otomatis dari `products.purchase_price` untuk
item baru pada jalur Quotation yang telah diperbaiki.

Alasan bisnis: - Harga jual disepakati dengan Customer pada Quotation. -
Harga modal baru diketahui setelah Purchasing bernegosiasi dan mencapai
kesepakatan dengan Supplier. - Harga modal harus dicatat berdasarkan
transaksi pembelian aktual, bukan ditebak dari harga master produk. -
`unit_cost_snapshot = NULL` berarti biaya belum diketahui, bukan nol.

Draft lama yang dipertahankan tidak boleh kehilangan snapshot biaya yang
sudah ada.

Dampak lanjutan: - Perhitungan profit/komisi tidak boleh menganggap
biaya `NULL` sebagai nol. - Basis komisi perlu ditentukan setelah biaya
aktual tersedia dari proses Purchasing/PO Supplier. - Seeder simulasi
komisi yang diperiksa telah melewati Sales Order yang itemnya belum
memiliki biaya modal, tetapi alur produksi komisi tetap perlu
diverifikasi.

## 4. Trash dan Recover Quotation

Kebijakan yang disepakati: **Draft Quotation dihapus menggunakan soft
delete dan disimpan di Trash tanpa batas waktu; tidak ada penghapusan
permanen otomatis.**

Implementasi yang dikerjakan:

-   Hanya Draft aktif yang memenuhi ketentuan dan tidak memiliki
    dependensi Sales Order yang dapat di-soft-delete.
-   Alasan penghapusan dicatat.
-   Quotation yang sudah masuk Trash dapat dipulihkan tanpa batas usia.
-   Nomor Quotation tetap dicadangkan ketika dokumen berada di Trash.
-   Detail Trash bersifat read-only.
-   Aksi transaksi seperti Edit, Submit, Approve, Reject, Convert, dan
    Print tidak tersedia untuk Quotation Trash.
-   Tombol Recover tersedia sesuai permission `quotations.restore`.
-   Route Print untuk Quotation Trash ditolak.
-   Tidak ditambahkan endpoint permanent delete untuk Quotation.
-   Policy Quotation pada Seeder diubah agar permanent delete tidak
    diizinkan dan tidak memakai retensi berbasis usia.

**Batas verifikasi:** perilaku route, service, dan tampilan sudah
diperiksa secara statis serta sebagian melalui tes yang disiapkan.
PHPUnit belum dijalankan karena masalah isolasi database. Pemeriksaan
scheduler, database event, atau proses cleanup eksternal tetap menjadi
tanggung jawab verifikasi deployment.

## 5. Konversi Quotation ke Sales Order

Jalur konversi yang dikerjakan membawa snapshot transaksi Quotation ke
Sales Order, termasuk:

-   Jenis item.
-   Nama item.
-   Kode produk snapshot jika tersedia.
-   Satuan.
-   Quantity.
-   Harga jual.
-   Biaya modal snapshot jika sudah tersedia.
-   Subtotal dan informasi transaksi terkait.

Konversi tidak boleh membuat stok atau mengarang data biaya modal.

Untuk item manual tanpa Product ID, kebutuhan pemetaan ke Inventory
harus diselesaikan sebelum operasi gudang yang mensyaratkan Product ID
dapat dilakukan.

**Status:** implementasi source konversi sudah tersedia, tetapi
transaksi database end-to-end dan integrasi Goods Issue belum dibuktikan
melalui PHPUnit/runtime test yang aman.

## 6. Akurasi Nominal dan Format Dokumen

Perbaikan yang telah dikerjakan:

-   Validasi nominal desimal pada request dan service.
-   Harga JSON bertipe float/integer ditolak; harga dikirim sebagai
    string desimal.
-   Kalkulasi menggunakan `BigDecimal`.
-   Pembulatan pajak dan nominal mengikuti half-up.
-   Overflow nominal ditolak.
-   Formatter bersama dipakai pada beberapa tampilan Quotation dan
    laporan/cetak yang terkait.
-   Nilai snapshot ditampilkan tanpa konversi float yang dapat
    menghilangkan presisi.

Contoh format input API: - Benar: `"0.01"` - Benar: `"1000000.50"` -
Benar: `"1234567890123.45"` - Tidak sesuai kontrak: `1000000.50` sebagai
angka JSON.

Klien API atau integrasi lain yang mengirim harga sebagai angka JSON
perlu disesuaikan menjadi string desimal.

## 7. File dan Area Source yang Terdampak

Daftar berikut merangkum area source yang pernah masuk staging untuk
kontribusi Quotation. Daftar final tetap harus dicocokkan dengan
`git diff --cached --name-status` sebelum commit.

### Backend

-   `app/Http/Controllers/Sales/QuotationController.php`
-   `app/Http/Requests/Sales/DecideQuotationRequest.php`
-   `app/Http/Requests/Sales/StoreQuotationRequest.php`
-   `app/Http/Requests/Sales/UpdateQuotationRequest.php`
-   `app/Models/CRM/Customer.php`
-   `app/Models/Inventory/Product.php`
-   `app/Models/Sales/Quotation.php`
-   `app/Models/Sales/QuotationItem.php`
-   `app/Models/Sales/SalesOrder.php`
-   `app/Models/Sales/SalesOrderItem.php`
-   `app/Policies/QuotationPolicy.php`
-   `app/Services/Sales/QuotationService.php`
-   `app/Support/Sales/QuotationFormat.php`

### Database

-   `database/migrations/2026_11_22_120000_change_quotation_item_quantity_to_integer.php`
-   `database/migrations/2026_11_25_120000_allow_manual_quotation_and_sales_order_items.php`
-   `database/seeders/Demo/CommissionSimulationSeeder.php`
-   `database/seeders/System/OperationPolicySeeder.php`

### Frontend dan tampilan

-   `resources/js/app.js`
-   `resources/js/quotation-items.js`
-   `resources/views/sales/quotations/`
-   `resources/views/print/quotations/`
-   `routes/app.php`
-   `routes/sales.php`

### Tes

-   `tests/Browser/quotation-price-modes.js`
-   `tests/Feature/Sales/QuotationAuthorizationTest.php`
-   `tests/Feature/Sales/QuotationWorkflowTest.php`

Perubahan pada `Customer.php`, `Product.php`, `SalesOrder.php`,
`routes/app.php`, Seeder, dan `.gitignore` perlu diperiksa lagi saat
review tim karena menyentuh area yang juga dapat digunakan modul lain.
Jangan menganggap semua file tersebut eksklusif milik Quotation.

## 8. Hasil Verifikasi yang Sudah Dilaporkan

  ---------------------------------------------------------------------------
  Pemeriksaan             Hasil yang dilaporkan       Batasan
  ----------------------- --------------------------- -----------------------
  PHP syntax/lint         Lulus pada file yang        Bukan tes runtime
                          diperiksa                   transaksi

  Blade compilation       Lulus pada template yang    Bukan tes HTTP penuh
                          diperiksa

  JavaScript syntax       Lulus                       Bukan tes semua
                                                      browser/semua kondisi

  Vite build              Berhasil di direktori       Bundle publik perlu
                          sementara                   dicek sesuai manifest
                                                      saat deployment

  Chrome headless         Skenario Create/Edit,       Menggunakan
                          tambah/hapus, pencarian,    fixture/response
                          autofill, mode              sintetis, bukan
                          katalog/manual, payload,    persistensi DB
                          dan modal diuji

  Validasi desimal tanpa  Lulus untuk string desimal, Tidak menggantikan tes
  DB                      rounding, invalid input,    DB
                          dan overflow pada skenario
                          yang dilaporkan

  Render dokumen dengan   Nilai snapshot konsisten    Tidak membuktikan
  fixture                 pada tampilan yang          writer Invoice produksi
                          diperiksa

  PHPUnit                 **Belum dijalankan**        Isolasi database belum
                                                      aman

  Migration pada engine   **Belum                     Perlu DB uji terisolasi
  target                  dijalankan/diverifikasi**

  Persistensi transaksi   **Belum dibuktikan**        Perlu tes aman setelah
  end-to-end                                          isolasi DB
  ---------------------------------------------------------------------------

### Peringatan keselamatan database testing

Audit sebelumnya menemukan koneksi development dan testing menggunakan
akun MySQL efektif yang sama dengan hak akses global `ALL PRIVILEGES`
dan `GRANT OPTION`. Walaupun konfigurasi aplikasi menunjuk
`meditech_testing`, akun tersebut juga memiliki hak ke database
development.

Karena `RefreshDatabase` dapat menjalankan `migrate:fresh`, PHPUnit
**tidak boleh dijalankan** sampai: 1. Akun testing terpisah dibuat. 2.
Hak akses dibatasi hanya ke schema testing. 3. Runner dikunci ke
`APP_ENV=testing` dan database `meditech_testing`. 4. Pemeriksaan guard
sebelum `RefreshDatabase` diterapkan. 5. Identitas koneksi aktual dan
seluruh grant diverifikasi ulang. 6. Owner menyetujui bahwa schema
testing boleh dibangun ulang.

Jangan menjalankan migration atau seeder pada database
development/production hanya untuk menghilangkan status tes yang belum
dijalankan.

## 9. Daftar PR Integrasi Lanjutan

Bagian ini adalah daftar pekerjaan untuk tim setelah kontribusi
Quotation masuk ke branch/review. Daftar ini **tidak menyatakan bahwa
fitur terkait telah selesai**.

### PR-INT-01 --- Customer Quick Create dan Generator Kode Bersama

**Area:** Master Data + Quotation

Pekerjaan: - Temukan/definisikan format `customer_code` resmi Master
Data. - Sediakan satu generator kode bersama. - Master Data dan
Quotation harus memanggil generator yang sama. - Terapkan validasi
keunikan kode dan penanganan benturan kode secara transaksional. -
Tambahkan permission dan audit sesuai pola Master Data. - Quick Create
harus membuat Customer melalui mekanisme resmi, bukan menyimpan nama
bebas tanpa relasi Master Data.

**Acceptance criteria:** - Kode yang dibuat dari Master Data dan
Quotation mengikuti format yang sama. - Tidak ada generator kedua. -
Tidak ada kode duplikat. - Customer tersimpan dan dapat direferensikan
oleh Quotation secara konsisten.

### PR-INT-02 --- Pengaturan Tarif PPN 12% dan Otorisasi

**Area:** Application Settings + Quotation + Sales Order + Invoice

Pekerjaan: - Selaraskan default/fallback dan Seeder menjadi 12% sesuai
keputusan bisnis terbaru. - Sediakan pengaturan tarif pajak melalui
Settings aplikasi. - Hanya Super Admin, Manager, dan Finance
Manager/Director yang boleh mengubah tarif. - Sales dan role lain hanya
membaca tarif yang berlaku. - Quotation baru mengambil tarif dari
konfigurasi aktif. - Sales Order dan Invoice mempertahankan tarif dan
nilai pajak snapshot dari transaksi sumber. - Jangan menghitung ulang
dokumen historis saat pengaturan pajak berubah.

**Temuan awal:** audit source terakhir masih menemukan 11% di fallback
`QuotationService`, `CompanyDocumentSettingSeeder`, dan
`QuotationSeeder`. Seeder demo juga masih menghitung pajak menggunakan
11%. Nilai tersebut harus direkonsiliasi pada PR ini.

**Acceptance criteria:** - Default efektif 12%. - Role yang tidak berhak
tidak dapat mengubah tarif melalui UI maupun request langsung. -
Perubahan tarif hanya memengaruhi transaksi baru sesuai aturan bisnis. -
Snapshot transaksi lama tetap utuh.

### PR-INT-03 --- Invoice Dibuat dari Sales Order

**Area:** Sales Order + Invoice/Finance

Pekerjaan: - Finance memilih Sales Order sebagai sumber Invoice. -
Sistem menampilkan preview data Customer, item, quantity, harga satuan,
subtotal, pajak, dan total yang berasal dari SO. - Field item dan harga
tidak diketik ulang oleh Finance. - Simpan `so_item_id` sebagai
referensi item sumber. - Pastikan nama, kode snapshot, satuan, quantity
yang ditagihkan, harga, diskon historis jika relevan, dan subtotal
konsisten dengan SO. - Dukung penagihan penuh atau parsial jika memang
disyaratkan alur bisnis. - Validasi quantity Invoice agar tidak melebihi
sisa quantity yang belum ditagihkan. - Cegah item SO yang sama ditagih
ganda melebihi kuantitas yang disepakati. - Header Invoice mengambil
snapshot nilai transaksi dari SO, bukan menghitung ulang dari Master
Product.

**Temuan awal:** `InvoiceSeeder` sudah mencontohkan pengambilan item
melalui `sales_order_items` dan `so_item_id`. Namun, pencarian source
sebelumnya belum menemukan writer/controller/service produksi yang
membuat `invoice_items`. Seeder bukan bukti bahwa alur produksi sudah
tersedia.

**Acceptance criteria:** - Invoice hanya dapat dibuat dari SO yang valid
sesuai status bisnis. - Preview sama dengan sumber SO. - Item manual
tetap dapat diteruskan melalui referensi `so_item_id`. - Penagihan
parsial/penuh tervalidasi dan tidak melampaui sisa tagihan. - Nilai
Invoice tidak berubah saat Product Master berubah.

### PR-INT-04 --- Pemetaan Item Manual ke Inventory/Warehouse

**Area:** Product Master + Sales Order + Inventory + Warehouse

Pekerjaan: - Tentukan proses pemetaan item manual menjadi Product Master
jika barang fisik memerlukan stok, serial number, atau Goods Issue. -
Jangan membuat SKU palsu otomatis pada Quotation. - Item jasa tidak
boleh dipaksa masuk ke proses serial number/stok. - Item barang tanpa
Product ID harus memiliki status/pesan yang jelas sebelum operasi
gudang. - Tentukan siapa yang berwenang melakukan pemetaan dan bagaimana
audit trail-nya.

**Acceptance criteria:** - Barang fisik yang memerlukan Inventory
memiliki Product ID sebelum operasi stok. - Jasa tidak memerlukan serial
number atau Goods Issue barang. - Tidak ada pengurangan/penambahan stok
tanpa pemetaan dan validasi. - Snapshot Quotation dan SO tetap terjaga
setelah pemetaan.

### PR-INT-05 --- Purchasing PO Supplier dan Biaya Modal Aktual

**Area:** Purchasing + Sales Order + Quotation/Profitability

Pekerjaan: - PO Supplier dibuat setelah Customer menyetujui penawaran
dan SO tersedia. - PO Supplier dapat mereferensikan SO untuk mengambil
item, jenis, satuan, dan quantity. - Harga beli diinput berdasarkan
negosiasi aktual dengan Supplier, terpisah dari harga jual SO. - Simpan
Supplier sesuai keputusan desain Purchasing yang berlaku. - Biaya modal
aktual disimpan pada snapshot item pembelian/SO sesuai rancangan data
yang disepakati. - Jangan mengisi biaya modal dengan `0` hanya karena
belum diketahui. - Tentukan cara menangani beberapa Supplier atau
beberapa PO untuk satu SO.

**Acceptance criteria:** - Harga jual SO tidak tertimpa oleh harga beli
PO. - Biaya modal baru dianggap tersedia setelah transaksi pembelian
disepakati. - Profit/komisi menggunakan biaya aktual yang valid. -
Histori harga jual dan harga beli dapat ditelusuri terpisah.

### PR-INT-06 --- Penerimaan Barang dan Delivery Note Warehouse

**Area:** Purchasing + Warehouse + Inventory

Pekerjaan: - Selaraskan alur penerimaan barang agar tidak ada Goods
Receipt dan Delivery Note yang menduplikasi dokumen/operasi yang sama. -
Sesuai keputusan rancangan sebelumnya, operasi penerimaan dan inisiasi
serial number difokuskan pada Warehouse. - Delivery Note menjadi output
dokumen penerimaan/penyerahan sesuai rancangan bisnis yang disetujui. -
Purchasing hanya melihat informasi customer yang diperlukan dan menunggu
Delivery Note Warehouse sebelum akses print yang disepakati tersedia. -
Referensi detail barang harus berasal dari dokumen pembelian/SPO yang
benar, bukan salah mengambil SO jika sumber fisiknya adalah PO
Supplier. - Quantity serial number harus sesuai jumlah unit barang
fisik. - Jasa tidak dibuatkan serial number. - Kolom read-only dan
editable harus dibedakan secara visual dan konsisten.

**Acceptance criteria:** - Tidak ada proses penerimaan ganda. - Sumber
item dan quantity dapat ditelusuri ke dokumen yang benar. - Satu unit
barang fisik memiliki serial number sesuai kebijakan. - Jasa tidak masuk
ke proses serial number. - Print Purchasing hanya tersedia setelah
dokumen Warehouse yang menjadi sumber telah dibuat.

### PR-INT-07 --- Profit, Komisi, dan Rekonsiliasi Biaya

**Area:** Finance + Sales + Purchasing

Pekerjaan: - Tentukan kapan biaya modal dianggap final. - Pastikan biaya
`NULL` tidak diperlakukan sebagai nol. - Perbarui perhitungan
profit/komisi setelah biaya aktual dari Purchasing tersedia. - Tentukan
perlakuan untuk SO yang memiliki sebagian item sudah diketahui biayanya
dan sebagian belum. - Rekonsiliasi nilai jual SO, biaya beli PO, dan
profit transaksi.

**Acceptance criteria:** - Tidak ada profit/komisi final dari biaya yang
belum diketahui tanpa status yang jelas. - Perhitungan dapat ditelusuri
per item dan per transaksi. - Perubahan biaya memiliki audit trail dan
tidak menimpa histori tanpa aturan.

### PR-INT-08 --- Pengujian Integrasi dan Isolasi Database

**Area:** QA/DevOps + seluruh modul terkait

Pekerjaan: - Siapkan akun database testing khusus dengan hak terbatas
pada schema testing. - Kunci environment dan database target pada
runner. - Tambahkan guard sebelum `RefreshDatabase`. - Verifikasi
migration up/down pada database uji terisolasi. - Jalankan tes
Quotation, Sales Order, Invoice, Purchasing, dan Warehouse secara
bertahap. - Jalankan tes regresi untuk Trash, Recover, permission,
snapshot, nominal, dan konversi. - Pastikan tidak ada tes yang dapat
menghapus atau mengubah database development.

**Acceptance criteria:** - `CURRENT_USER()` adalah akun testing yang
disetujui. - `SELECT DATABASE()` persis menunjuk schema testing. - Grant
tidak memberi akses tulis ke schema development/production. - Migration
dan tes lulus pada lingkungan terisolasi. - Hasil tes dicatat dengan
jelas; tes yang belum dijalankan tidak diberi status PASS.

## 10. Risiko dan Ketergantungan Lintas Modul

  -----------------------------------------------------------------------
  Area                    Risiko jika integrasi   Tindakan tim
                          belum selesai
  ----------------------- ----------------------- -----------------------
  Customer                Quick Create belum      Selesaikan PR-INT-01
                          memakai generator
                          Master Data

  Pajak                   Konfigurasi/fallback    Selesaikan PR-INT-02
                          masih memiliki nilai
                          11%

  Invoice                 Writer produksi belum   Selesaikan PR-INT-03
                          terverifikasi

  Inventory               Item manual belum tentu Selesaikan PR-INT-04
                          memiliki Product ID

  Purchasing              Biaya modal baru        Selesaikan PR-INT-05
                          diketahui setelah       dan PR-INT-07
                          negosiasi

  Warehouse               Operasi barang fisik    Selesaikan PR-INT-06
                          memerlukan pemetaan,
                          quantity, dan serial
                          number

  Testing                 Akun testing masih      Selesaikan PR-INT-08
                          memiliki hak global
                          yang berisiko
  -----------------------------------------------------------------------

## 11. Catatan Git dan Proses Handoff

Pada pemeriksaan sebelumnya: - Branch kerja yang dilaporkan:
`feat/jakoy-quotation`. - Baseline/HEAD yang dilaporkan saat audit:
`d94d26b9baa3a8df472f59db17358c6d74454a4c`. - Sebanyak 39 file pernah
dipilih untuk staging secara selektif. - File nested project
`mediatech_system/`, file backup, `phpunit.xml`, dan
`tests/Feature/Finance/CashFlowTest.php` tidak dimasukkan dalam daftar
staging yang dilaporkan. - `.env.testing` terdeteksi di-ignore oleh
`.gitignore`. - Pernah ditemukan dua trailing whitespace pada
`QuotationService.php`; jalankan kembali pemeriksaan staged sebelum
commit untuk memastikan sudah bersih. - Belum ada bukti commit atau push
berhasil pada catatan ini.

### Checklist sebelum commit dan push

1.  Pastikan branch aktif adalah `feat/jakoy-quotation`.
2.  Jalankan `git status --short`.
3.  Jalankan `git diff --cached --name-status`.
4.  Pastikan tidak ada `.env`, `.env.testing`, credential, file backup,
    nested repository, log, atau file yang bukan scope.
5.  Jalankan `git diff --cached --check`; hasil harus bersih.
6.  Review `git diff --cached --stat` dan diff file yang menyentuh Model
    Customer, Product, Sales Order, route aplikasi, Seeder, serta
    `.gitignore`.
7.  Pastikan dokumen catatan integrasi ini ikut di-stage jika tim
    menyetujuinya.
8.  Commit dengan pesan yang menjelaskan kontribusi Quotation.
9.  Push hanya ke branch fitur `feat/jakoy-quotation`, bukan langsung ke
    `main`.
10. Buat Pull Request ke `main` dan cantumkan bagian PR integrasi yang
    masih terbuka.
11. Jangan menjalankan migration pada database bersama/production
    sebagai bagian dari proses push.
12. Jangan menyatakan seluruh tes lulus jika PHPUnit belum dijalankan.

Contoh perintah setelah seluruh pemeriksaan lulus:

``` powershell
git status --short
git diff --cached --check
git diff --cached --stat
git commit -m "feat(sales): implement quotation workflow"
git push -u origin feat/jakoy-quotation
```

## 12. Pesan Handoff untuk Tim

Kontribusi JAKOY pada tahap ini berfokus pada fondasi modul Quotation:
pengelolaan dokumen, Draft Trash dan Recover, interaksi item
katalog/manual, validasi harga, kalkulasi nominal, snapshot transaksi,
dan persiapan konversi ke Sales Order.

Beberapa pekerjaan lintas modul masih harus dilanjutkan bersama,
terutama generator Customer bersama Master Data, konfigurasi pajak 12%,
writer Invoice berbasis Sales Order, pemetaan item manual ke Inventory,
proses Purchasing/PO Supplier, Delivery Note Warehouse, dan pengujian
integrasi dengan database yang benar-benar terisolasi.

Dengan demikian, branch Quotation dapat direview dan diintegrasikan
sebagai kontribusi fitur, sementara PR lanjutan tetap dicatat dan
ditangani secara terpisah. **Merge ke main dan deployment tetap
mengikuti review, keputusan tim, serta hasil verifikasi integrasi dan
keamanan database.**
