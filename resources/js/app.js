import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;
window.ppdbCountdown = (endsAt) => ({
    label: '',
    timer: null,
    start() {
        const update = () => {
            const distance = new Date(endsAt).getTime() - Date.now();
            if (distance <= 0) {
                this.label = 'Pendaftaran segera ditutup.';
                window.clearInterval(this.timer);
                return;
            }

            const days = Math.floor(distance / 86400000);
            const hours = Math.floor((distance % 86400000) / 3600000);
            const minutes = Math.floor((distance % 3600000) / 60000);
            this.label = `Pendaftaran berakhir dalam ${days} hari ${hours} jam ${minutes} menit`;
        };

        update();
        this.timer = window.setInterval(update, 60000);
    },
    destroy() {
        window.clearInterval(this.timer);
    },
});
Alpine.start();
