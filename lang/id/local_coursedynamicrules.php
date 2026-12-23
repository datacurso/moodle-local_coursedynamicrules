<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Plugin strings are defined here.
 *
 * @package     local_coursedynamicrules
 * @category    string
 * @copyright   2025 Wilber Narvaez <https://datacurso.com>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['actions'] = 'Tindakan';
$string['actions_help'] = 'Tindakan digunakan untuk menentukan apa yang akan dijalankan ketika ketentuan aturan terpenuhi';
$string['addactions'] = 'Tambah tindakan';
$string['addconditions'] = 'Tambah ketentuan';
$string['after'] = 'Setelah';
$string['allcourseactivitymodules'] = 'Semua modul aktivitas kursus';
$string['availabilitybusy'] = 'Pembatasan akses aktivitas ini sedang diubah oleh proses lain. Tidak ada yang diubah: coba lagi sebentar lagi.';
$string['availableplaceholders'] = 'Placeholder yang tersedia';
$string['backtolistrules'] = 'Kembali ke daftar aturan';
$string['basedate'] = 'Tanggal dasar';
$string['basedate_help'] = 'Pilih tanggal acuan untuk mengevaluasi ketidakaktifan:

* **Sejak tanggal pendaftaran**: Dihitung sejak pengguna terdaftar.
* **Sejak tanggal mulai kursus**: Dihitung sejak tanggal mulai kursus.
* **Sejak aturan diaktifkan**: Dihitung sejak aturan pertama kali diaktifkan. Menjeda dan mengaktifkan kembali aturan tidak mengatur ulang hitungan.';
$string['before'] = 'Sebelum';
$string['checklicensekey'] = 'Periksa kunci lisensi';
$string['cleanupallmodules'] = 'Bersihkan pembatasan pengguna di semua aktivitas';
$string['cleanupallmodules_desc'] = 'Nonaktif secara bawaan. Saat nonaktif, penghapusan, ekspor, dan pembersihan setelah pemulihan hanya mencakup kursus yang memiliki aturan Smart Rules AI (dan pembatasan yang ditulis plugin). <strong>Peringatan: saat aktif, plugin juga menghapus pengguna dari pembatasan akses per pengguna yang ditulis manual oleh pengajar, di kursus tanpa aturan</strong>: penghapusan privasi menghapus id orang tersebut, dan pemulihan aktivitas dari situs lain mengosongkannya. Pembatasan yang kosong dapat membuat aktivitas tertutup bagi semua orang sampai pengajar mengubahnya.';
$string['complete_activity'] = 'Aktivitas selesai';
$string['complete_activity_condition_info'] = 'Ketentuan ini akan memeriksa pengguna mana yang telah menyelesaikan modul aktivitas yang dipilih.';
$string['complete_activity_description'] = 'Pengguna yang telah menyelesaikan modul aktivitas "{$a->moddescription}"';
$string['completiondate'] = 'Tanggal penyelesaian';
$string['componenttargetmissing'] = 'Aktivitas yang dipilih tidak lagi tersedia di kursus ini, sehingga komponen ini tidak akan pernah berlaku.';
$string['conditions'] = 'Ketentuan';
$string['conditions_help'] = 'Ketentuan digunakan untuk mendefinisikan syarat yang harus dipenuhi agar tindakan aturan dijalankan';
$string['copiedtoclipboard'] = 'Disalin ke papan klip';
$string['copytoclipboard'] = 'Salin ke papan klip';
$string['course_inactivity'] = 'Ketidakaktifan kursus dalam interval waktu';
$string['course_inactivity_custom_description'] = 'Pengguna tanpa aktivitas di kursus selama interval {$a->intervals} {$a->unit} sejak {$a->basedate}';
$string['course_inactivity_info'] = 'Ketentuan ini akan memeriksa pengguna yang tidak memiliki aktivitas di kursus dalam interval waktu yang ditentukan.';
$string['course_inactivity_recurring_description'] = 'Pengguna tanpa aktivitas di kursus pada interval berulang {$a->intervals} {$a->unit} sejak {$a->basedate}';
$string['course_inactivity_task'] = 'Tugas ketidakaktifan kursus';
$string['coursedynamicrules:createaction'] = 'Buat tindakan';
$string['coursedynamicrules:createcondition'] = 'Buat ketentuan';
$string['coursedynamicrules:createrule'] = 'Buat aturan';
$string['coursedynamicrules:deleteaction'] = 'Hapus tindakan';
$string['coursedynamicrules:deletecondition'] = 'Hapus ketentuan';
$string['coursedynamicrules:deleterule'] = 'Hapus aturan';
$string['coursedynamicrules:manageaction'] = 'Kelola tindakan';
$string['coursedynamicrules:managecondition'] = 'Kelola ketentuan';
$string['coursedynamicrules:managerule'] = 'Kelola aturan';
$string['coursedynamicrules:notification'] = 'Kirim notifikasi';
$string['coursedynamicrules:updateaction'] = 'Perbarui tindakan';
$string['coursedynamicrules:updatecondition'] = 'Perbarui ketentuan';
$string['coursedynamicrules:updaterule'] = 'Perbarui aturan';
$string['coursedynamicrules:viewaction'] = 'Lihat tindakan';
$string['coursedynamicrules:viewcondition'] = 'Lihat ketentuan';
$string['coursedynamicrules:viewrule'] = 'Lihat aturan';
$string['courselink'] = 'Tautan kursus';
$string['coursemoduleelementnotfound'] = 'Elemen pemilihan modul aktivitas kursus tidak ditemukan.';
$string['coursename'] = 'Nama kursus';
$string['coursestartdate'] = 'Tanggal mulai kursus';
$string['createaiactivity'] = 'Buat aktivitas penguatan AI';
$string['createaiactivity_action_info'] = 'Tindakan ini akan meminta layanan Datacurso AI untuk membuat aktivitas penguatan yang dipersonalisasi bagi pengguna yang memenuhi ketentuan aturan.';
$string['createaiactivity_beforemod'] = 'Tempatkan sebelum aktivitas';
$string['createaiactivity_beforemod_help'] = 'Pilih aktivitas yang harus didahului sumber baru, atau biarkan opsi default untuk menambahkannya di akhir bagian.';
$string['createaiactivity_beforemod_none'] = 'Jangan posisikan sebelum aktivitas lain';
$string['createaiactivity_description'] = 'Hasilkan aktivitas penguatan AI di bagian "{$a->section}" menggunakan prompt "{$a->prompt}"';
$string['createaiactivity_generateimages'] = 'Hasilkan gambar dengan AI';
$string['createaiactivity_generateimages_label'] = 'Izinkan AI menyertakan gambar yang dihasilkan saat didukung.';
$string['createaiactivity_placeholders_info'] = 'Placeholder yang tersedia: <code>{$a->coursename}</code>, <code>{$a->courseurl}</code>, <code>{$a->fullname}</code>, <code>{$a->firstname}</code>, <code>{$a->lastname}</code>.';
$string['createaiactivity_prompt'] = 'Prompt AI';
$string['createaiactivity_prompt_help'] = 'Tulis instruksi yang akan dikirim ke layanan AI. Anda dapat menyertakan placeholder yang akan diganti sebelum pengiriman.';
$string['createaiactivity_section'] = 'Bagian kursus';
$string['createrule'] = 'Buat aturan';
$string['customintervals'] = 'Interval khusus';
$string['customintervals_help'] = 'Masukkan angka yang dipisahkan koma yang mewakili periode ketidakaktifan (mis., "7,14,30").';
$string['datacurso'] = 'Datacurso';
$string['date_from_course_start'] = 'Sejak tanggal mulai kursus';
$string['date_from_enrollment'] = 'Sejak tanggal pendaftaran';
$string['date_from_now'] = 'Sejak aturan diaktifkan';
$string['days'] = 'Hari';
$string['deleteactioncheck'] = 'Apakah Anda benar-benar yakin ingin menghapus tindakan ini sepenuhnya?';
$string['deletecondition'] = 'Hapus ketentuan';
$string['deleteconditioncheck'] = 'Apakah Anda benar-benar yakin ingin menghapus ketentuan ini sepenuhnya?';
$string['deletedaction'] = 'Tindakan dihapus <b>{$a}</b>';
$string['deletedcondition'] = 'Ketentuan dihapus <b>{$a}</b>';
$string['deletedrule'] = 'Aturan dihapus <b>{$a}</b>';
$string['deleterule'] = 'Hapus aturan';
$string['deleterulecheck'] = 'Apakah Anda benar‑benar yakin ingin menghapus aturan ini sepenuhnya?';
$string['deletingcondition'] = 'Menghapus ketentuan "{$a}"';
$string['deletingrule'] = 'Menghapus aturan "{$a}"';
$string['description'] = 'Deskripsi';
$string['editactions'] = 'Edit tindakan';
$string['editconditions'] = 'Edit ketentuan';
$string['editrule'] = 'Edit aturan';
$string['enableactivity'] = 'Aktifkan aktivitas';
$string['enableactivity_action_info'] = 'Tindakan ini akan mengaktifkan modul aktivitas yang dipilih bagi pengguna yang memenuhi kriteria aturan.';
$string['enableactivity_alreadygated'] = 'Aksi lain sudah membuka "{$a}", dalam aturan ini atau aturan lain. Dua aksi tidak dapat membuka aktivitas yang sama: Moodle mensyaratkan keduanya telah membukanya untuk seorang siswa, sehingga menambahkannya di sini akan menutupnya bagi siswa yang sudah dibukakan oleh aksi lain. Pilih aktivitas lain. Melepaskannya dari aksi lain hanya mungkin selama aturan aksi itu belum pernah diaktifkan.';
$string['enableactivity_description'] = 'Aktifkan aktivitas "{$a}"';
$string['enableactivity_noactivities'] = 'Aktifkan aktivitas: belum ada yang dipilih';
$string['enablegradegreaterthanorequal_help'] = 'Aktifkan nilai lebih besar atau sama dengan';
$string['enablegradelessthan'] = 'Aktifkan nilai kurang dari';
$string['enrollmentdate'] = 'Tanggal pendaftaran';
$string['erasedstudent'] = 'Siswa';
$string['erasurepending'] = 'Smart Rules AI tidak dapat menyelesaikan penghapusan di semua aktivitas karena proses lain sedang mengubah pembatasan aksesnya. Penghapusan yang tertunda sudah dicatat dan diselesaikan oleh tugas terjadwal.';
$string['erasuretextfailed'] = 'Smart Rules AI tidak dapat menghapus siswa dari semua teks aktivitas {$a}. Edit aktivitas itu secara manual; penghapusan lainnya sudah dilakukan.';
$string['errorgradeoutofrange'] = 'Nilai harus antara {$a->min} dan {$a->max}.';
$string['errormaxgradeexceeded'] = 'Nilai tidak boleh melebihi nilai maksimum untuk aktivitas.';
$string['errornegativegrade'] = 'Nilai harus 0 atau lebih.';
$string['errornocoursemodule'] = 'Anda harus memilih aktivitas dari kursus ini.';
$string['event:remote_erasure_failed'] = 'Penghapusan jarak jauh permintaan AI terus gagal';
$string['expectedcompletiondate'] = 'Tanggal penyelesaian yang diharapkan';
$string['firstname'] = 'Nama depan pengguna';
$string['fullname'] = 'Nama lengkap pengguna';
$string['generalsettings'] = 'Pengaturan umum';
$string['grade'] = 'Nilai';
$string['grade_in_activity'] = 'Nilai pada aktivitas';
$string['grade_in_activity_condition_info'] = 'Ketentuan ini akan memeriksa pengguna yang memperoleh nilai yang ditentukan pada modul aktivitas yang dipilih.';
$string['grade_in_activity_description'] = 'Untuk "{$a->moddescription}", nilai berikut harus diperoleh: {$a->gradestring}';
$string['gradegreaterthanorequal'] = 'harus &#x2265;';
$string['gradegreaterthanorequal_help'] = 'Ketentuan terpenuhi jika nilai pengguna lebih besar atau sama dengan nilai yang ditentukan.';
$string['gradegreaterthanorequalvalue'] = '&#x2265; {$a}';
$string['gradelessthan'] = 'harus <';
$string['gradelessthan_help'] = 'Ketentuan terpenuhi jika nilai pengguna kurang dari nilai yang ditentukan.';
$string['gradelessthanvalue'] = '< {$a}';
$string['hours'] = 'Jam';
$string['intervaltype'] = 'Jenis interval';
$string['intervaltype_help'] = 'Pilih cara interval akan dievaluasi:

* **Interval khusus**: Tambahkan nilai yang dipisahkan koma (mis., 7,14,30) untuk mengevaluasi ketidakaktifan pada titik waktu tertentu.
* **Interval berulang**: Mengevaluasi ketidakaktifan pada interval berulang (mis., setiap 7 hari).';
$string['intervalunit'] = 'Satuan waktu';
$string['intervalunit_help'] = 'Pilih satuan waktu untuk interval.';
$string['invalidbasedate'] = 'Jenis tanggal dasar tidak valid {$a}';
$string['invalidruleid'] = 'ID aturan tidak valid';
$string['lastname'] = 'Nama belakang pengguna';
$string['licensekey'] = 'Kunci lisensi';
$string['licensekey_desc'] = 'Kunci lisensi diperlukan untuk menggunakan plugin ini';
$string['licensekeycompany'] = 'Kunci lisensi untuk: {$a}';
$string['licensekeycompany_desc'] = 'Kunci lisensi diperlukan untuk menggunakan plugin ini untuk perusahaan: {$a}';
$string['licensekeyinvalid'] = 'Kunci lisensi telah kedaluwarsa atau tidak valid. Silakan kunjungi <a href="https://shop.datacurso.com/clientarea.php" target="_blank">Shop Datacurso</a> untuk memperbarui atau membeli kunci baru.';
$string['licensekeyvalid'] = 'Kunci lisensi valid';
$string['messagebody'] = 'Isi';
$string['messagebody_help'] = 'Placeholder berikut dapat disertakan dalam pesan:

* Nama kursus {$a->coursename}
* Nama lengkap pengguna {$a->fullname}
* Nama depan pengguna {$a->firstname}
* Nama belakang pengguna {$a->lastname}
* Nama modul aktivitas kursus {$a->modulename}
* Nama instansi modul aktivitas kursus {$a->moduleinstancename}';
$string['messageprovider:smart_rules_ai_notification'] = 'Notifikasi Smart Rules AI';
$string['messagesubject'] = 'Subjek';
$string['minutes'] = 'Menit';
$string['missing_plugins_warning'] = '🔔 Tingkatkan notifikasi Anda! Plugin <strong>Datacurso Message Hub</strong> kami memungkinkan Anda mengirim notifikasi melalui WhatsApp dan SMS menggunakan penyedia seperti Twilio.
<br>
<a href="https://shop.datacurso.com/clientarea.php" target="_blank">Klik di sini untuk membeli dan mengaktifkannya sekarang!</a>';
$string['moduleinstancename'] = 'Nama instansi modul aktivitas kursus';
$string['modulename'] = 'Nama modul aktivitas kursus';
$string['months'] = 'Bulan';
$string['mustselectonerole'] = 'Anda harus memilih setidaknya satu peran.';
$string['name'] = 'Nama';
$string['no_complete_activity'] = 'Aktivitas belum selesai';
$string['no_complete_activity_condition_info'] = 'Ketentuan ini akan memeriksa pengguna yang belum menyelesaikan modul aktivitas yang dipilih setelah tanggal yang ditentukan.';
$string['no_complete_activity_description'] = 'Pengguna yang belum menyelesaikan modul aktivitas "{$a->moddescription}" setelah {$a->expectedcompletiondate}';
$string['no_complete_activity_task'] = 'Tugas aktivitas belum selesai';
$string['no_course_access'] = 'Tidak ada akses ke kursus';
$string['no_course_access_condition_info'] = 'Ketentuan ini akan memeriksa pengguna yang tidak mengakses kursus ini dalam jangka waktu yang ditentukan.';
$string['no_course_access_description'] = 'Pengguna yang lebih dari {$a->periodvalue} {$a->periodunit} tanpa mengakses kursus ini.';
$string['no_course_access_task'] = 'Tugas tanpa akses kursus';
$string['notification_action_info'] = 'Tindakan ini akan mengirim notifikasi kepada pengguna yang memenuhi kriteria aturan.';
$string['now'] = 'Saat aturan diaktifkan';
$string['passgrade'] = 'Penyelesaian aktivitas dengan nilai lulus';
$string['passgrade_condition_info'] = 'Ketentuan ini akan memeriksa pengguna yang menyelesaikan modul aktivitas yang dipilih dengan nilai lulus.';
$string['passgrade_description'] = 'Pengguna yang telah menyelesaikan modul aktivitas "{$a}" dengan nilai lulus';
$string['period'] = 'Periode';
$string['period_help'] = 'Jumlah waktu minimum seorang pengguna tidak boleh mengakses kursus.';
$string['plugin_disabled'] = 'Tindakan ini memerlukan plugin <strong>{$a->pluginname}</strong> diaktifkan. Silakan buka halaman <a href="{$a->enableurl}" target="_blank">{$a->enableurl}</a>, cari <strong>{$a->visiblename}</strong> dan aktifkan.';
$string['plugin_missing'] = 'Tindakan ini memerlukan plugin <strong>{$a->pluginname}</strong> terpasang dan diaktifkan. Silakan unduh dari <a href="{$a->downloadurl}" target="_blank">{$a->downloadurl}</a> dan pasang.';
$string['pluginname'] = 'Smart Rules AI';
$string['pluginnotavailable'] = 'Plugin ini tidak tersedia karena lisensi produk telah kedaluwarsa atau tidak valid. Silakan kunjungi <a href="https://shop.datacurso.com/clientarea.php" target="_blank">Shop Datacurso</a> untuk memperbarui atau membeli lisensi baru.';
$string['privacy:export:activitykey'] = 'Nomor ID aktivitas yang dibuat oleh aturan AI untuk Anda. Ini adalah kode yang dihitung dari tindakan aturan dan id pengguna Anda: id Anda tidak dapat diperoleh kembali darinya, tetapi kode ini menandai aktivitas tersebut sebagai aktivitas yang dibuat untuk Anda, sehingga termasuk data Anda. Kode ini dihapus ketika data Anda dihapus.';
$string['privacy:export:airequests'] = 'Permintaan aktivitas AI yang disimpan oleh layanan kursus (Smart Rules AI)';
$string['privacy:export:airequestsexplained'] = 'Setiap entri adalah permintaan yang dikirim situs ini ke layanan kursus Datacurso untuk membuat aktivitas AI bagi Anda. Untuk setiap utas, layanan menyimpan instruksi aktivitas, konfigurasi permintaan, dan aktivitas yang dihasilkan. ID utas yang kosong berarti permintaan dibuat sebelum plugin mencatat ID utas. Saat data Anda dihapus, plugin meminta layanan menghapus utas-utas ini dan baru melupakannya di sini setelah layanan mengonfirmasi. Tanggal pada erasurerequested berarti penghapusannya telah diminta dan layanan kursus belum mengonfirmasinya; permintaan dari kursus yang dihapus dicantumkan dalam konteks Anda sendiri.';
$string['privacy:export:namedrestriction'] = 'Pembatasan aktivitas yang menyebut Anda (Smart Rules AI)';
$string['privacy:export:namedrestrictionexplained'] = 'Id pengguna Anda disebut dalam {$a} pembatasan akses pada aktivitas ini: pembatasan yang menyebut orang ini; pembuatnya tidak ditentukan. Pembatasan itu mungkin ditulis oleh pengajar atau oleh aturan. Penghapusan data Anda untuk plugin ini menghapus id Anda darinya. Tidak ada data pengguna lain yang ditampilkan di sini.';
$string['privacy:export:pending'] = 'Perubahan pembatasan akses yang tertunda';
$string['privacy:export:pending:pendingerase'] = 'Penghapusan Anda dari pembatasan akses aktivitas ini belum dilakukan. Sebuah tugas akan menyelesaikannya.';
$string['privacy:export:pending:pendinggrant'] = 'Sebuah aturan menunggu untuk menambahkan Anda ke pembatasan akses aktivitas ini.';
$string['privacy:export:pending:pendingrevoke'] = 'Pencabutan Anda dari pembatasan akses aktivitas ini setelah akun Anda dihapus belum dilakukan. Sebuah tugas akan menyelesaikannya.';
$string['privacy:export:restorenote'] = 'Pembatasan aktivitas yang tidak dapat diatribusikan oleh pemulihan kursus (Smart Rules AI)';
$string['privacy:export:restorenote:ambiguous'] = 'Saat kursus dipulihkan, lebih dari satu pembatasan pada aktivitas ini bisa jadi yang ditulis oleh aturan, sehingga tidak satu pun diatribusikan ke Smart Rules AI. Id pengguna Anda masih tercantum di setidaknya salah satunya.';
$string['privacy:export:restorenote:inferred'] = 'Saat kursus dipulihkan, pembatasan yang mencantumkan id pengguna Anda pada aktivitas ini diatribusikan ke Smart Rules AI hanya berdasarkan dugaan, bukan dari catatan tentang apa yang ditulis aturan.';
$string['privacy:export:restorenote:toolarge'] = 'Smart Rules AI tidak dapat menulis ulang pembatasan akses aktivitas ini, sehingga id pengguna Anda masih tercantum di dalamnya.';
$string['privacy:export:restorenoteexplained'] = 'Id pengguna Anda tersimpan dalam pembatasan akses pada aktivitas ini yang tidak dapat dibuktikan ditulis oleh Smart Rules AI. Penghapusan data Anda untuk plugin ini menghapus id Anda darinya, kecuali jika alasannya menyatakan pembatasan terlalu besar: dalam hal itu, mintalah administrator situs atau pengajar meninjaunya. Tidak ada data pengguna lain yang ditampilkan di sini.';
$string['privacy:metadata:course_modules:idnumber'] = 'Nomor ID aktivitas yang dibuat oleh aturan AI. Plugin mengisinya dengan kunci yang dihitung dari tindakan aturan dan id pengguna siswa (hash berkunci yang diawali cdrai_), agar aktivitas yang sama tidak pernah dibuat dua kali untuk siswa yang sama. Id pengguna tidak dapat diperoleh kembali dari kunci tersebut, tetapi kunci itu diturunkan darinya, sehingga diperlakukan sebagai data siswa: kunci diekspor bersama data siswa dan dihapus ketika data tersebut dihapus. Teks aktivitas tersebut dapat menyebut siswa: ketika data itu dihapus, nama, email, nama pengguna, dan nomor ID diganti dengan kata netral.';
$string['privacy:metadata:datacurso_ai:client_request_id'] = 'ID acak (UUID) yang dibuat situs ini untuk setiap permintaan dan dikirim bersamanya, sehingga layanan dapat menemukan dan menghapus permintaan meskipun jawabannya hilang. ID ini tidak menunjuk siapa pun; ID ini juga dicatat di situs ini bersama permintaan.';
$string['privacy:metadata:datacurso_ai:site_id'] = 'Pengenal acak dan permanen dari situs Moodle ini. Plugin ini tidak mengisinya: koneksi Datacurso bersama (aiprovider_datacurso) menambahkannya ke permintaan aktivitas dan persetujuan rencananya. Layanan kursus memerlukannya untuk menerapkan batas permintaan per situs dan membatasi penghapusan hanya pada situs ini.';
$string['privacy:metadata:datacurso_ai:site_url'] = 'Alamat situs Moodle ini. Plugin ini tidak mengisinya, tetapi versi koneksi Datacurso bersama (aiprovider_datacurso) yang terpasang menambahkannya ke setiap permintaan yang dikirimnya.';
$string['privacy:metadata:datacurso_ai:tenant_id'] = 'Nomor tenant Workplace yang lisensinya digunakan oleh permintaan. Koneksi Datacurso bersama (aiprovider_datacurso) menambahkannya ke permintaan; plugin ini tidak mengisinya.';
$string['privacy:metadata:datacurso_ai:timezone'] = 'Zona waktu akun yang menjalankan permintaan. Plugin ini tidak mengisinya: koneksi Datacurso bersama (aiprovider_datacurso) menambahkannya ke setiap permintaan yang dikirimnya. Aturan dijalankan dari tugas terjadwal, sehingga biasanya ini adalah zona waktu akun yang menjalankan tugas (umumnya administrator) atau zona waktu bawaan situs, bukan milik siswa.';
$string['privacy:metadata:datacurso_ai:userid'] = 'Pseudonim dari pengguna yang dibuatkan aktivitas penguatan, bukan ID pengguna Moodle. Plugin ini membuat pseudonim itu sendiri dengan koneksi Datacurso bersama (aiprovider_datacurso) dan menaruhnya di permintaan, bukan ID asli: ID asli tidak pernah keluar dari situs, tetapi semua permintaan siswa yang sama membawa pseudonim yang sama, sehingga layanan dapat menghubungkannya. Pseudonim dikirim bersama permintaan aktivitas dan persetujuan rencananya, agar penggunaan ditagihkan ke siswa tersebut dan bukan ke akun tempat tugas terjadwal berjalan.';
$string['privacy:metadata:datacurso_course_service'] = 'Layanan kursus Datacurso menyimpan, untuk setiap permintaan aktivitas AI, sebuah utas berisi apa yang diterima dan apa yang dihasilkannya. Penghapusan utas-utas ini diminta melalui layanan kursus; sampai layanan mengonfirmasi, permintaan tetap tercatat di situs ini dan penghapusan dicoba lagi.';
$string['privacy:metadata:datacurso_course_service:generated_activity'] = 'Aktivitas yang dihasilkan layanan untuk siswa.';
$string['privacy:metadata:datacurso_course_service:instructions'] = 'Instruksi aktivitas yang diterima layanan untuk siswa.';
$string['privacy:metadata:datacurso_course_service:request_config'] = 'Konfigurasi permintaan: bahasa, pembuatan gambar, dan persetujuan.';
$string['privacy:metadata:datacurso_course_service:userid'] = 'ID siswa yang menjadi tujuan permintaan.';
$string['privacy:metadata:local_coursedynamicrules_aireq'] = 'Permintaan aktivitas AI yang dikirim plugin ke layanan kursus untuk setiap siswa, agar dapat diekspor dan penghapusannya diminta.';
$string['privacy:metadata:local_coursedynamicrules_aireq:actionid'] = 'Aksi aturan yang membuat permintaan.';
$string['privacy:metadata:local_coursedynamicrules_aireq:clientrequestid'] = 'ID acak yang dibuat situs ini untuk permintaan dan dikirim bersamanya ke layanan kursus, sehingga permintaan dapat ditemukan dan dihapus meskipun jawabannya hilang. ID ini tidak menunjuk siapa pun.';
$string['privacy:metadata:local_coursedynamicrules_aireq:cmid'] = 'Aktivitas yang dihasilkan oleh permintaan, setelah ada.';
$string['privacy:metadata:local_coursedynamicrules_aireq:courseid'] = 'Kursus tempat permintaan dibuat.';
$string['privacy:metadata:local_coursedynamicrules_aireq:erasureattempts'] = 'Berapa kali berturut-turut penghapusan permintaan di layanan kursus gagal atau tidak dapat diverifikasi.';
$string['privacy:metadata:local_coursedynamicrules_aireq:erasurefailedat'] = 'Kapan upaya penghapusan terakhir yang gagal atau tidak terverifikasi terjadi.';
$string['privacy:metadata:local_coursedynamicrules_aireq:erasurerequested'] = 'Kapan penghapusan permintaan diminta. Permintaan tetap tercatat sampai layanan kursus mengonfirmasi penghapusan.';
$string['privacy:metadata:local_coursedynamicrules_aireq:threadid'] = 'ID utas yang diberikan layanan kursus untuk permintaan.';
$string['privacy:metadata:local_coursedynamicrules_aireq:timecreated'] = 'Kapan permintaan dibuat.';
$string['privacy:metadata:local_coursedynamicrules_aireq:userid'] = 'Siswa yang menjadi tujuan permintaan.';
$string['privacy:metadata:local_coursedynamicrules_restnote'] = 'Pembatasan akses yang tidak dapat diatribusikan ke plugin oleh pemulihan kursus, dicatat untuk setiap pengguna yang dicantumkannya agar pengguna dapat diberi tahu dalam ekspor privasi.';
$string['privacy:metadata:local_coursedynamicrules_restnote:actionid'] = 'Aksi aturan yang mungkin memiliki pembatasan tersebut, bila diketahui.';
$string['privacy:metadata:local_coursedynamicrules_restnote:cmid'] = 'Aktivitas yang pembatasan aksesnya mencantumkan pengguna.';
$string['privacy:metadata:local_coursedynamicrules_restnote:courseid'] = 'Kursus dari aktivitas tersebut.';
$string['privacy:metadata:local_coursedynamicrules_restnote:reason'] = 'Mengapa pembatasan dicatat: lebih dari satu pembatasan kandidat (ambiguous), diatribusikan hanya berdasarkan dugaan (inferred), atau tidak dapat ditulis ulang saat penghapusan (toolarge), atau perubahan yang menunggu karena proses lain sedang menulisnya (pending).';
$string['privacy:metadata:local_coursedynamicrules_restnote:timecreated'] = 'Kapan catatan direkam.';
$string['privacy:metadata:local_coursedynamicrules_restnote:userid'] = 'Pengguna yang dicantumkan oleh pembatasan.';
$string['privacy:remotedata'] = 'Data yang disimpan oleh layanan kursus (Smart Rules AI)';
$string['privacy:remotedataexplained'] = 'Apa yang disimpan layanan kursus Datacurso tentang Anda untuk aktivitas AI plugin ini, sebagaimana dikembalikan saat ekspor ini dibuat: setiap permintaan (pengaturan dan hasil yang dihasilkan), konsumsi AI setiap permintaan (operasi, model, dan token) dan pesan setiap percakapan. Hanya utas yang tercatat di situs ini untuk Anda yang diminta.';
$string['privacy:remotedataunavailable'] = 'Data yang disimpan oleh layanan kursus Datacurso tidak dapat diambil saat ekspor ini dibuat (layanan tidak tersedia atau penyedia AI dinonaktifkan). Permintaan yang tercatat di situs ini tercantum di atas; minta administrator situs mengulangi ekspor untuk menyertakannya.';
$string['provider_not_enabled_warning'] = 'Aktifkan notifikasi dengan <strong>Datacurso Message Hub</strong> agar tindakan ini dapat mengirim notifikasi melalui WhatsApp dan SMS menggunakan penyedia seperti Twilio.
Anda dapat mengaktifkannya dari <a href="{$a}" target="_blank">Pengaturan notifikasi</a> dengan mencari <strong>Smart Rules AI notification</strong>.
<br>
<a href="https://docs.datacurso.com/index.php?title=Message_Hub" target="_blank">Lihat dokumentasi untuk informasi lebih lanjut.</a>';
$string['providerupdaterequired'] = 'Smart Rules AI tidak tersedia saat ini. Silakan hubungi administrator situs.';
$string['providerupdaterequired_admin'] = 'Smart Rules AI memerlukan penyedia AI Datacurso (aiprovider_datacurso) 1.7.0 atau lebih baru. Versi yang terpasang lebih lama, sehingga Smart Rules AI dijeda: tidak ada aturan yang dijalankan dan halamannya tetap tertutup. Perbarui penyedia AI Datacurso ke 1.7.0 atau lebih baru untuk menggunakannya lagi.';
$string['recurringinterval'] = 'Interval berulang';
$string['recurringinterval_help'] = 'Masukkan nilai numerik yang mewakili interval ketidakaktifan berulang (mis., "7" untuk setiap 7 hari ketidakaktifan).';
$string['remote_erasure_task'] = 'Kirim penghapusan permintaan aktivitas AI yang tertunda ke layanan kursus';
$string['remoteerasurepending'] = 'Penghapusan yang tertunda di layanan kursus';
$string['remoteerasurepending_attempts'] = 'Upaya gagal';
$string['remoteerasurepending_desc'] = 'Siswa yang penghapusan permintaan AI-nya di layanan kursus telah tertunda lebih dari {$a} hari. Tugas terjadwal terus mengirimkannya; penghapusan dianggap selesai hanya setelah layanan mengonfirmasinya dan ekspor tidak lagi mengembalikan datanya.';
$string['remoteerasurepending_firstrequested'] = 'Tertunda sejak';
$string['remoteerasurepending_lastfailure'] = 'Kegagalan terakhir';
$string['remoteerasurepending_more'] = 'Dan {$a} lainnya.';
$string['remoteerasurepending_none'] = 'Tidak ada penghapusan yang tertunda lebih lama dari itu.';
$string['remoteerasurepending_requests'] = 'Permintaan';
$string['remoteerasurepending_summary'] = '{$a} siswa dengan penghapusan yang tertunda lebih lama dari itu.';
$string['remoteerasurepending_user'] = 'ID pengguna';
$string['remoteerasurependingdays'] = 'Hari sebelum penghapusan tertunda dilaporkan';
$string['remoteerasurependingdays_desc'] = 'Penghapusan permintaan AI di layanan kursus yang masih tertunda setelah jumlah hari ini dicantumkan di bawah, agar dapat ditindaklanjuti. Bawaan: 7.';
$string['remoteerasurependingdays_invalid'] = 'Masukkan jumlah hari berupa bilangan bulat, minimal 1.';
$string['rolestonotify'] = 'Peran yang diberi notifikasi';
$string['rolestonotify_help'] = 'Pilih peran yang harus dimiliki pengguna untuk menerima notifikasi. Anda harus memilih setidaknya satu.';
$string['ruleactive'] = 'Aktif';
$string['ruleactive_help'] = 'Aktifkan atau nonaktifkan aturan';
$string['ruleadd'] = 'Tambah aturan';
$string['ruleaddedsuccessfully'] = 'Aturan berhasil ditambahkan';
$string['ruleinactive'] = 'Tidak aktif';
$string['rules'] = 'Aturan';
$string['rules_help'] = 'Aturan digunakan untuk mendefinisikan serangkaian ketentuan dan tindakan yang akan dijalankan';
$string['ruleupdatedsuccessfully'] = 'Aturan berhasil diperbarui';
$string['searchcourseactivitymodules'] = 'Cari modul aktivitas kursus';
$string['selectanactivity'] = 'Pilih aktivitas';
$string['sendnotification'] = 'Kirim notifikasi';
$string['sendnotification_description'] = 'Kirim notifikasi "{$a}" kepada pengguna';
$string['task_skipped_plugindisabled'] = 'Plugin dinonaktifkan di penyedia AI Datacurso; eksekusi dilewati.';
$string['task_skipped_providerupdaterequired'] = 'Penyedia AI Datacurso lebih lama dari 1.7.0; eksekusi dilewati. Perbarui penyedia AI Datacurso ke 1.7.0 atau lebih baru.';
$string['typemissing'] = 'Nilai "type" hilang';
$string['weeks'] = 'Minggu';
