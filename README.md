# MAKL — Aplikasi Monitoring Produksi

Aplikasi berbasis **Laravel** dan **Tabler UI** untuk mencatat dan memantau hasil produksi harian (**target vs aktual**) per lini dan per shift di **PT Mega Andalan Kalasan (MAK)**.

<img width="960" height="480" alt="Dasboard Png" src="https://github.com/user-attachments/assets/5319c7b5-f7f4-4b86-a2b9-69a9476a9f11" />

## Fitur Utama
- **CRUD Data Master:** Lini Produksi, Mesin, Produk, dan Shift Kerja
- **Target & Hasil Produksi:** Input target harian dan realisasi hasil produksi per shift beserta jumlah produk *reject*
- **Catatan Downtime Mesin:** Pencatatan kendala mesin, kategori, dan durasi berhenti (menit)
- **Dashboard & Laporan:** Grafik perbandingan target vs aktual, tabel pencapaian target (%), serta export laporan ke **Excel (.xlsx)** dan **PDF**

## Struktur Tabel Inti
`production_lines` · `machines` · `products` · `shifts` · `production_plans` · `production_outputs` · `downtimes`

## Cara Menjalankan Project
```bash
git clone [https://github.com/verelchandra15-creator/Starter_Laravel.git](https://github.com/verelchandra15-creator/Starter_Laravel.git) makl-monitoring
cd makl-monitoring
composer install
cp .env.example .env
php artisan key:generate<img width="960" height="480" alt="Dasboard Png" src="https://github.com/user-attachments/assets/2df2a648-5588-471c-9c4f-ee72f5c40269" />
