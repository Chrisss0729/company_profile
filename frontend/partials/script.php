<!-- BACK TO TOP BUTTON  -->
<a href="#" class="shadow btn-primary rounded-circle back-to-top">
    <i class="fas fa-chevron-up"></i>
</a>

<script src="./templates-user/assets/vendors/js/glightbox.min.js"></script>

<script type="text/javascript">
    const lightbox = GLightbox({
        'touchNavigation': true,
        'href': 'https://www.youtube.com/watch?v=J9lS14nM1xg',
        'type': 'video',
        'source': 'youtube', //vimeo, youtube or local
        'width': 900,
        'autoPlayVideos': 'true',
    });
</script>
<script src="./templates-user/assets/js/bootstrap.bundle.min.js"></script>

<style>
    .heading-line {
        position: relative;
        width: 80px;
        /* lebih pendek */
        height: 3px;
        margin: 30px auto 50px;
        border-radius: 50px;
        background: linear-gradient(90deg, #6b46c1, #9f7aea);
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
    }

    .heading-line::before,
    .heading-line::after {
        content: "";
        position: absolute;
        top: 50%;
        width: 40px;
        /* lebih pendek dari sebelumnya */
        height: 2px;
        transform: translateY(-50%);
        background: #c4b5fd;
        opacity: 0.7;
        border-radius: 50px;
    }

    .heading-line::before {
        left: -50px;
    }

    .heading-line::after {
        right: -50px;
    }

    .btn-purple {
        background-color: #6b46c1 !important;
        /* ungu */
        border-color: #6b46c1 !important;
        color: #fff !important;
        /* teks putih */
        transition: all 0.3s ease;
    }

    .btn-purple:hover {
        background-color: #553c9a !important;
        /* ungu lebih gelap */
        border-color: #553c9a !important;
        color: #fff !important;
    }
</style>