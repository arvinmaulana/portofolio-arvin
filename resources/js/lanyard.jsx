import { createRoot } from 'react-dom/client';
import Lanyard from './lanyard/Lanyard';

const el = document.getElementById('lanyard');

// Warna tali, tepi kartu, dan logam untuk tiap tema
const WARNA = {
    dark:  { strapColor: '#ededed', cardColor: '#ededed', metal: 'silver' },
    light: { strapColor: '#171a2b', cardColor: '#171a2b', metal: 'graphite' },
};

if (el) {
    const root = createRoot(el);
    const html = document.documentElement;

    const gambar = () => {
        const warna = WARNA[html.dataset.theme] || WARNA.light;
        root.render(<Lanyard frontImage={el.dataset.foto} finish="matte" {...warna} />);
    };

    gambar();

    // Gambar ulang setiap kali tombol tema ditekan
    new MutationObserver(gambar).observe(html, { attributes: true, attributeFilter: ['data-theme'] });
}