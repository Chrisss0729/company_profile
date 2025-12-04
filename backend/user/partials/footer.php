<footer class="footer pt-3">
    <div class="container-fluid">
        <div class="row align-items-center justify-content-lg-between">
            <div class="col-lg-6 mb-lg-0 mb-4">
                <div class="copyright text-center text-sm text-muted text-lg-start">
                    © <script>
                        document.write(new Date().getFullYear())
                    </script>,
                    made with <i class="fa fa-heart"></i> by
                    <a href="https://www.creative-tim.com" class="font-weight-bold" target="_blank">Chriss</a>
                    for a better web.
                </div>
            </div>
            <div class="col-lg-6">
                <ul class="nav nav-footer justify-content-center justify-content-lg-end">
                    <li class="nav-item">
                        <a href="https://www.creative-tim.com" class="nav-link text-muted" target="_blank">SMKN 1 Sanden</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</footer>

<style>
    html,
    body {
        height: 100%;
        margin: 0;
    }

    #app {
        min-height: 100%;
        display: flex;
        flex-direction: column;
    }

    .page-container {
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    #main {
        flex: 1;
        padding-bottom: 60px;
        /* sesuaikan dengan tinggi footer */
    }

    .footer {
        position: fixed;
        bottom: 0;
        right: 0;
        width: 85%;
        background: #fff;
        border-top: 1px solid #ddd;
        padding: 10px 20px;
        z-index: 999;
        /* biar di atas konten lain */
    }
</style>