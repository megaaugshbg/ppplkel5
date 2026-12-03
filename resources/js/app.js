import './bootstrap';
import { pasangNavbarTransparan } from './navbar-transparan';
import { pasangCarousel } from './carousel';
import { pasangTampilSandi } from './tampil-sandi';
import { pasangRakitLogo } from './rakit-logo';

// Modul Vite dimuat setelah HTML diurai, jadi elemen halaman sudah tersedia.
pasangNavbarTransparan();
pasangCarousel();
pasangTampilSandi();
pasangRakitLogo();
