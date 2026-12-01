<section class="panel">
<h2>Demo Function</h2>
<table>
  <thead>
    <tr>
      <th>Function</th>
      <th>Contoh pemanggilan</th>
      <th>Hasil</th>
    </tr>
  </thead>
  
  <tbody>
  <tr>
    <td>formatRupiah()</td>
    <td>formatRupiah(150000)</td>
    <td><?= e(formatRupiah(150000)) ?></td>
  </tr>
  <tr>
    <td>hitungDiskon()</td>
    <td>hitungDiskon(200000, 15)</td>
    <td><?= e(formatRupiah(hitungDiskon(200000, 15))) ?></td>
  </tr>
  <tr>
    <td>validasiEmail()</td>
    <td>validasiEmail('siswa@mail.com')</td>
    <td><?= validasiEmail('siswa@mail.com') ? 'Email valid' : 'Email tidak valid' ?></td>
  </tr>
  <tr>
    <td>ringkasTeks()</td>
    <td>ringkasTeks('Belajar PHP modular', 12)</td>
    <td><?= e(ringkasTeks('Belajar PHP modular', 12)) ?></td>
  </tr>
  <tr>
    <td>konversiCelciusKeFahrenheit()</td>
    <td>konversiCelciusKeFahrenheit(30)</td>
    <td><?= e((string)konversiCelciusKeFahrenheit(30)) ?> &deg;F</td>
  </tr>
  <tr>
    <td>tentukanStatusNilai()</td>
    <td>tentukanStatusNilai(88)</td>
    <td><?= e(tentukanStatusNilai(88)) ?></td>
  </tr>
  <tr>
    <td>hitungTotal()</td>
    <td>hitungTotal(12000, 3)</td>
    <td><?= e(formatRupiah(hitungTotal(12000, 3))) ?>
  </td></tr>
  </tbody>
</table>
<p class="note">Tiga function latihan utama: konversiCelciusKeFahrenheit(), tentukanStatusNilai(), dan hitungTotal().</p>
</section>
