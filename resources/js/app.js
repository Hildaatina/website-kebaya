import './bootstrap';

import Alpine from 'alpinejs';
import './bootstrap';
import 'aos/dist/aos.css';
import AOS from 'aos';

AOS.init({
    duration: 1000, // durasi animasi (ms)
    once: true,     // animasi hanya 1x saat scroll pertama
});


window.Alpine = Alpine;

Alpine.start();
