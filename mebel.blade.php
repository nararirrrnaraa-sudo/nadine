<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KayuJati.id</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="header">
    <h1>🌸 KayuJati.id</h1>
    <p>E-Katalog Furnitur Modern & Elegan</p>
</div>

<div class="container">

    <div class="sidebar">
        <button onclick="filterKategori('Semua')">🏠 Semua</button>
        <button onclick="filterKategori('Ruang Tamu')">🛋️ Ruang Tamu</button>
        <button onclick="filterKategori('Kamar Tidur')">🛏️ Kamar Tidur</button>
        <button onclick="filterKategori('Dapur')">🍽️ Dapur</button>
        <button onclick="filterKategori('Ruang Kerja')">💻 Ruang Kerja</button>
        <button onclick="filterKategori('Outdoor')">🌳 Outdoor</button>
    </div>

    <div class="content">

        <div class="hero">
            <h2>🪑 Furnitur Premium untuk Rumah Impian</h2>
            <p>
                Temukan berbagai furnitur berkualitas untuk ruang tamu,
                kamar tidur, dapur, ruang kerja, dan taman.
            </p>
        </div>

        <div class="dashboard">

            <div class="box">
                <p>Total Produk</p>
                <h2 id="totalProduk">15</h2>
            </div>

            <div class="box">
                <p>Total Kategori</p>
                <h2>5</h2>
            </div>

        </div>

        <input
            type="text"
            id="search"
            placeholder="Cari furnitur atau bahan kayu..."
            class="search">

        <div id="produkContainer" class="grid"></div>

    </div>

</div>

<script>

const mebelData = [

{id:1,nama_furnitur:"Sofa Jati",bahan_kayu:"Jati",harga:4500000,stok:5,kategori_ruangan:"Ruang Tamu"},
{id:2,nama_furnitur:"Meja Kopi",bahan_kayu:"Mahoni",harga:1800000,stok:4,kategori_ruangan:"Ruang Tamu"},
{id:3,nama_furnitur:"Rak TV",bahan_kayu:"Jati",harga:2500000,stok:3,kategori_ruangan:"Ruang Tamu"},

{id:4,nama_furnitur:"Ranjang Queen",bahan_kayu:"Jati",harga:6000000,stok:4,kategori_ruangan:"Kamar Tidur"},
{id:5,nama_furnitur:"Lemari Pakaian",bahan_kayu:"Mahoni",harga:5000000,stok:3,kategori_ruangan:"Kamar Tidur"},
{id:6,nama_furnitur:"Meja Rias",bahan_kayu:"Jati",harga:3000000,stok:2,kategori_ruangan:"Kamar Tidur"},

{id:7,nama_furnitur:"Meja Makan",bahan_kayu:"Jati",harga:5500000,stok:5,kategori_ruangan:"Dapur"},
{id:8,nama_furnitur:"Kitchen Island",bahan_kayu:"Mahoni",harga:7000000,stok:2,kategori_ruangan:"Dapur"},
{id:9,nama_furnitur:"Kursi Bar",bahan_kayu:"Jati",harga:1500000,stok:4,kategori_ruangan:"Dapur"},

{id:10,nama_furnitur:"Meja Kerja",bahan_kayu:"Jati",harga:3500000,stok:5,kategori_ruangan:"Ruang Kerja"},
{id:11,nama_furnitur:"Kursi Ergonomis",bahan_kayu:"Mahoni",harga:2500000,stok:4,kategori_ruangan:"Ruang Kerja"},
{id:12,nama_furnitur:"Rak Buku",bahan_kayu:"Jati",harga:2200000,stok:3,kategori_ruangan:"Ruang Kerja"},

{id:13,nama_furnitur:"Kursi Taman",bahan_kayu:"Jati",harga:1800000,stok:4,kategori_ruangan:"Outdoor"},
{id:14,nama_furnitur:"Meja Lipat",bahan_kayu:"Mahoni",harga:1200000,stok:5,kategori_ruangan:"Outdoor"},
{id:15,nama_furnitur:"Ayunan Kayu",bahan_kayu:"Jati",harga:3500000,stok:2,kategori_ruangan:"Outdoor"}

];

let dataAktif = [...mebelData];

document.getElementById("totalProduk").innerText = mebelData.length;

function getIcon(nama){

if(nama.includes("Sofa")) return "🛋️";
if(nama.includes("Meja")) return "🪵";
if(nama.includes("Rak")) return "📚";
if(nama.includes("Ranjang")) return "🛏️";
if(nama.includes("Lemari")) return "🚪";
if(nama.includes("Kursi")) return "🪑";
if(nama.includes("Kitchen")) return "🍽️";
if(nama.includes("Ayunan")) return "🎠";

return "🏠";

}

function renderProduk(data){

let html = "";

data.forEach(item=>{

html += `
<div class="card">

<h3>${getIcon(item.nama_furnitur)} ${item.nama_furnitur}</h3>

<p><b>Bahan:</b> ${item.bahan_kayu}</p>

<p><b>Harga:</b> Rp ${item.harga.toLocaleString()}</p>

<p class="${item.stok > 0 ? 'stok-ada' : 'stok-habis'}">
${item.stok > 0 ? "Stok : " + item.stok : "Pre Order / Stok Habis"}
</p>

<button onclick="pesan(${item.id})">
Pesan Sekarang
</button>

</div>
`;

});

document.getElementById("produkContainer").innerHTML = html;

}

renderProduk(mebelData);

function filterKategori(kategori){

if(kategori === "Semua"){

dataAktif = [...mebelData];

}else{

dataAktif = mebelData.filter(
item => item.kategori_ruangan === kategori
);

}

renderProduk(dataAktif);

}

document.getElementById("search").addEventListener("keyup",function(){

let key = this.value.toLowerCase();

let hasil = dataAktif.filter(item =>

item.nama_furnitur.toLowerCase().includes(key)
||
item.bahan_kayu.toLowerCase().includes(key)

);

renderProduk(hasil);

});

function pesan(id){

let produk = mebelData.find(item => item.id === id);

if(produk.stok > 0){

if(confirm("Yakin ingin memesan produk ini?")){

produk.stok--;

alert("Pesanan berhasil!");

}

}else{

alert("Stok habis, silakan pre-order.");

}

renderProduk(dataAktif);

}

</script>

<footer class="footer">
    <p>© 2026 KayuJati.id | E-Katalog Furnitur</p>
</footer>

</body>
</html>