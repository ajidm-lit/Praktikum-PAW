const teks = document.getElementById('teks');
const now = new Date();
const hour = now.getHours();

let text;
let bgColor;
let textColor;

if (hour >= 0 && hour <= 10) {
    text = 'Selamat Pagi';
    bgColor = '#FFF9C4';
    textColor = '#F9A825';
} else if (hour >= 11 && hour <= 14) {
    text = 'Selamat Siang';
    bgColor = '#FFE0B2';
    textColor = '#E65100';
} else if (hour >= 15 && hour <= 17) {
    text = 'Selamat Sore';
    bgColor = '#EDE7F6';
    textColor = '#6A1B9A';
} else {
    text = 'Selamat Malam';
    bgColor = '#E8EAF6';
    textColor = '#1A237E';
}

teks.innerHTML = text;
teks.style.color = textColor;
document.body.style.backgroundColor = bgColor;
