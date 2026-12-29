<?php

namespace Database\Seeders;

use App\Models\Kemitraan;
use Illuminate\Database\Seeder;

class DemoKemitraanSeeder extends Seeder
{
    public function run(): void
    {
        // Seluruh data di bawah ini adalah DATA SIMULASI, bukan data resmi.
        $rows = [
            ['Ahmad Fauzan, S.Pd.', 'SDN 01 Mataram (Simulasi)', 'SD', 'Kota Mataram', 'Digitalisasi Sekolah', 'Aktif', '2022-01-01'],
            ['Nur Aini Rahmawati, M.Pd.', 'SMPN 02 Mataram (Simulasi)', 'SMP', 'Kota Mataram', 'Pelatihan Guru', 'Aktif', '2022-01-30'],
            ['Lalu Rizki Pratama, S.Pd.', 'SMAN 03 Mataram (Simulasi)', 'SMA', 'Kota Mataram', 'Literasi & Perpustakaan', 'Proses', '2022-02-28'],
            ['Baiq Salsabila, S.Pd.', 'SMKN 04 Mataram (Simulasi)', 'SMK', 'Kota Mataram', 'Infrastruktur', 'Aktif', '2022-03-29'],
            ['I Made Arya, M.Pd.', 'SDN 05 Mataram (Simulasi)', 'SD', 'Kota Mataram', 'Kewirausahaan', 'Nonaktif', '2022-04-27'],
            ['Siti Mardiana, S.Pd.SD', 'SDN 01 Gerung (Simulasi)', 'SD', 'Lombok Barat', 'Beasiswa Siswa', 'Proses', '2022-05-26'],
            ['Muhammad Fikri, S.Pd.', 'SMPN 02 Gerung (Simulasi)', 'SMP', 'Lombok Barat', 'Digitalisasi Sekolah', 'Aktif', '2022-06-24'],
            ['Dewi Kartika Sari, M.Pd.', 'SMAN 03 Gerung (Simulasi)', 'SMA', 'Lombok Barat', 'Pelatihan Guru', 'Aktif', '2022-07-23'],
            ['Lalu Ahmad Firmansyah, S.Pd.', 'SMKN 04 Gerung (Simulasi)', 'SMK', 'Lombok Barat', 'Literasi & Perpustakaan', 'Proses', '2022-08-21'],
            ['Baiq Nurhasanah, S.Pd.', 'SDN 05 Gerung (Simulasi)', 'SD', 'Lombok Barat', 'Infrastruktur', 'Aktif', '2022-09-19'],
            ['Agus Setiawan, S.Pd.', 'SDN 01 Praya (Simulasi)', 'SD', 'Lombok Tengah', 'Kewirausahaan', 'Nonaktif', '2022-10-18'],
            ['Nurul Hidayah, M.Pd.', 'SMPN 02 Praya (Simulasi)', 'SMP', 'Lombok Tengah', 'Beasiswa Siswa', 'Proses', '2022-11-16'],
            ['M. Ilham Maulana, S.Pd.', 'SMAN 03 Praya (Simulasi)', 'SMA', 'Lombok Tengah', 'Digitalisasi Sekolah', 'Aktif', '2022-12-15'],
            ['Siti Rahmah, S.Pd.', 'SMKN 04 Praya (Simulasi)', 'SMK', 'Lombok Tengah', 'Pelatihan Guru', 'Aktif', '2023-01-13'],
            ['Lalu Aditya Pranata, M.Pd.', 'SDN 05 Praya (Simulasi)', 'SD', 'Lombok Tengah', 'Literasi & Perpustakaan', 'Proses', '2023-02-11'],
            ['Ahmad Fauzan, S.Pd.', 'SDN 01 Selong (Simulasi)', 'SD', 'Lombok Timur', 'Infrastruktur', 'Aktif', '2023-03-12'],
            ['Nur Aini Rahmawati, M.Pd.', 'SMPN 02 Selong (Simulasi)', 'SMP', 'Lombok Timur', 'Kewirausahaan', 'Nonaktif', '2023-04-10'],
            ['Lalu Rizki Pratama, S.Pd.', 'SMAN 03 Selong (Simulasi)', 'SMA', 'Lombok Timur', 'Beasiswa Siswa', 'Proses', '2023-05-09'],
            ['Baiq Salsabila, S.Pd.', 'SMKN 04 Selong (Simulasi)', 'SMK', 'Lombok Timur', 'Digitalisasi Sekolah', 'Aktif', '2023-06-07'],
            ['I Made Arya, M.Pd.', 'SDN 05 Selong (Simulasi)', 'SD', 'Lombok Timur', 'Pelatihan Guru', 'Aktif', '2023-07-06'],
            ['Siti Mardiana, S.Pd.SD', 'SDN 01 Tanjung (Simulasi)', 'SD', 'Lombok Utara', 'Literasi & Perpustakaan', 'Proses', '2023-08-04'],
            ['Muhammad Fikri, S.Pd.', 'SMPN 02 Tanjung (Simulasi)', 'SMP', 'Lombok Utara', 'Infrastruktur', 'Aktif', '2023-09-02'],
            ['Dewi Kartika Sari, M.Pd.', 'SMAN 03 Tanjung (Simulasi)', 'SMA', 'Lombok Utara', 'Kewirausahaan', 'Nonaktif', '2023-10-01'],
            ['Lalu Ahmad Firmansyah, S.Pd.', 'SMKN 04 Tanjung (Simulasi)', 'SMK', 'Lombok Utara', 'Beasiswa Siswa', 'Proses', '2023-10-30'],
            ['Baiq Nurhasanah, S.Pd.', 'SDN 05 Tanjung (Simulasi)', 'SD', 'Lombok Utara', 'Digitalisasi Sekolah', 'Aktif', '2023-11-28'],
            ['Agus Setiawan, S.Pd.', 'SDN 01 Sumbawa (Simulasi)', 'SD', 'Sumbawa', 'Pelatihan Guru', 'Aktif', '2023-12-27'],
            ['Nurul Hidayah, M.Pd.', 'SMPN 02 Sumbawa (Simulasi)', 'SMP', 'Sumbawa', 'Literasi & Perpustakaan', 'Proses', '2024-01-25'],
            ['M. Ilham Maulana, S.Pd.', 'SMAN 03 Sumbawa (Simulasi)', 'SMA', 'Sumbawa', 'Infrastruktur', 'Aktif', '2024-02-23'],
            ['Siti Rahmah, S.Pd.', 'SMKN 04 Sumbawa (Simulasi)', 'SMK', 'Sumbawa', 'Kewirausahaan', 'Nonaktif', '2024-03-23'],
            ['Lalu Aditya Pranata, M.Pd.', 'SDN 05 Sumbawa (Simulasi)', 'SD', 'Sumbawa', 'Beasiswa Siswa', 'Proses', '2024-04-21'],
            ['Ahmad Fauzan, S.Pd.', 'SDN 01 Taliwang (Simulasi)', 'SD', 'Sumbawa Barat', 'Digitalisasi Sekolah', 'Aktif', '2024-05-20'],
            ['Nur Aini Rahmawati, M.Pd.', 'SMPN 02 Taliwang (Simulasi)', 'SMP', 'Sumbawa Barat', 'Pelatihan Guru', 'Aktif', '2024-06-18'],
            ['Lalu Rizki Pratama, S.Pd.', 'SMAN 03 Taliwang (Simulasi)', 'SMA', 'Sumbawa Barat', 'Literasi & Perpustakaan', 'Proses', '2024-07-17'],
            ['Baiq Salsabila, S.Pd.', 'SMKN 04 Taliwang (Simulasi)', 'SMK', 'Sumbawa Barat', 'Infrastruktur', 'Aktif', '2024-08-15'],
            ['I Made Arya, M.Pd.', 'SDN 05 Taliwang (Simulasi)', 'SD', 'Sumbawa Barat', 'Kewirausahaan', 'Nonaktif', '2024-09-13'],
            ['Siti Mardiana, S.Pd.SD', 'SDN 01 Dompu (Simulasi)', 'SD', 'Dompu', 'Beasiswa Siswa', 'Proses', '2024-10-12'],
            ['Muhammad Fikri, S.Pd.', 'SMPN 02 Dompu (Simulasi)', 'SMP', 'Dompu', 'Digitalisasi Sekolah', 'Aktif', '2024-11-10'],
            ['Dewi Kartika Sari, M.Pd.', 'SMAN 03 Dompu (Simulasi)', 'SMA', 'Dompu', 'Pelatihan Guru', 'Aktif', '2024-12-09'],
            ['Lalu Ahmad Firmansyah, S.Pd.', 'SMKN 04 Dompu (Simulasi)', 'SMK', 'Dompu', 'Literasi & Perpustakaan', 'Proses', '2025-01-07'],
            ['Baiq Nurhasanah, S.Pd.', 'SDN 05 Dompu (Simulasi)', 'SD', 'Dompu', 'Infrastruktur', 'Aktif', '2025-02-05'],
            ['Agus Setiawan, S.Pd.', 'SDN 01 Woha (Simulasi)', 'SD', 'Bima', 'Kewirausahaan', 'Nonaktif', '2025-03-06'],
            ['Nurul Hidayah, M.Pd.', 'SMPN 02 Woha (Simulasi)', 'SMP', 'Bima', 'Beasiswa Siswa', 'Proses', '2025-04-04'],
            ['M. Ilham Maulana, S.Pd.', 'SMAN 03 Woha (Simulasi)', 'SMA', 'Bima', 'Digitalisasi Sekolah', 'Aktif', '2025-05-03'],
            ['Siti Rahmah, S.Pd.', 'SMKN 04 Woha (Simulasi)', 'SMK', 'Bima', 'Pelatihan Guru', 'Aktif', '2025-06-01'],
            ['Lalu Aditya Pranata, M.Pd.', 'SDN 05 Woha (Simulasi)', 'SD', 'Bima', 'Literasi & Perpustakaan', 'Proses', '2025-06-30'],
            ['Ahmad Fauzan, S.Pd.', 'SDN 01 Rasanae (Simulasi)', 'SD', 'Kota Bima', 'Infrastruktur', 'Aktif', '2025-07-29'],
            ['Nur Aini Rahmawati, M.Pd.', 'SMPN 02 Rasanae (Simulasi)', 'SMP', 'Kota Bima', 'Kewirausahaan', 'Nonaktif', '2025-08-27'],
            ['Lalu Rizki Pratama, S.Pd.', 'SMAN 03 Rasanae (Simulasi)', 'SMA', 'Kota Bima', 'Beasiswa Siswa', 'Proses', '2025-09-25'],
            ['Baiq Salsabila, S.Pd.', 'SMKN 04 Rasanae (Simulasi)', 'SMK', 'Kota Bima', 'Digitalisasi Sekolah', 'Aktif', '2025-10-24'],
            ['I Made Arya, M.Pd.', 'SDN 05 Rasanae (Simulasi)', 'SD', 'Kota Bima', 'Pelatihan Guru', 'Aktif', '2025-11-22']
        ];

        foreach ($rows as $r) {
            // Aman dijalankan ulang: sekolah yang sama diperbarui, bukan digandakan.
            Kemitraan::updateOrCreate(
                ['sekolah' => $r[1]],
                [
                    'nama' => $r[0],
                    'jenjang' => $r[2],
                    'kabupaten' => $r[3],
                    'bidang' => $r[4],
                    'status' => $r[5],
                    'tanggal' => $r[6],
                ]
            );
        }
    }
}
