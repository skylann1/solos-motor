<script>
    window.addEventListener('open-whatsapp', function(event) {
        const url = event.detail.url;
        if (confirm("ACC berhasil! Kirim pesan WhatsApp sekarang?")) {
            window.open(url, '_blank');
        }
    });
</script>
