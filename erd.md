Table users {
  id int [pk, increment]
  name varchar
  email varchar
  password varchar
  role varchar
  created_at datetime
}

Table kelas {
  id int [pk, increment]
  nama_kelas varchar
}

Table siswa {
  id int [pk, increment]
  nama varchar
  id_kelas int
}

Table jadwal {
  id int [pk, increment]
  id_kelas int
  hari varchar
  jam_masuk time
  jam_keluar time
}

Table absensi {
  id int [pk, increment]
  id_siswa int
  tanggal date
  status varchar
}

Table log_scan {
  id int [pk, increment]
  id_siswa int
  scan_time datetime
}

Ref: siswa.id_kelas > kelas.id
Ref: jadwal.id_kelas > kelas.id
Ref: absensi.id_siswa > siswa.id
Ref: log_scan.id_siswa > siswa.id