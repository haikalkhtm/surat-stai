<footer id="footer" class="footer dark-background">

    <div class="container footer-top">
        <div class="row gy-4">
            <div class="col-lg-5 col-md-12 footer-about">
                <a href="index.html" class="logo d-flex align-items-center">
                    <span style="font-size: 2rem;">STAI Sulthan Syarif Hasyim Siak Sri Indrapura</span>
                </a>
                <p>STAI Sulthan Syarif Hasyim Siak Sri Indrapura hadir untuk mencetak generasi penerus bangsa yang
                    kompeten dalam bidang agama dan ilmu pengetahuan, dengan memberikan layanan yang profesional dan
                    berkomitmen tinggi dalam mencerdaskan kehidupan bangsa.</p>
                <div class="social-links d-flex mt-4">
                    <a href="https://www.facebook.com/stai.sulthansyarifhasyim/?_rdc=2&_rdr#"><i
                            class="bi bi-facebook"></i></a>
                    <a href="https://www.instagram.com/stai_sulthan_syarif_hasyim/"><i class="bi bi-instagram"></i></a>
                    <a href="https://www.youtube.com/@staisulthansyarifhasyim8065/videos"><i
                            class="bi bi-youtube"></i></a>
                </div>
            </div>

            <div class="col-lg-2 col-6 footer-links">
                <h4>Layanan Kami</h4>
                <ul>
                
                        @if(isset($jenisSurats))
                        @foreach ($jenisSurats as $jenis)
                        <li>
                            
                            {{-- INI TOMBOL PEMICU MODAL --}}
                            <a href="#" class="open-form"
                                data-id="{{ $jenis->id }}"
                                data-nama="{{ $jenis->nama_surat }}"
                                data-kode="{{ $jenis->kode_surat }}"> {{-- Penting: data-kode --}}
                                {{ $jenis->nama_surat }}
                            </a>
                        </li>
                        @endforeach
                        @endif

                </ul>
            </div>

            <div class="col-lg-3 col-md-12 footer-contact text-center text-md-start">
                <h4>Kontak Kami</h4>
                <p>Jl. Raudhatul Thullab, Siak</p>
                <p>Riau, Indonesia</p>
                <p class="mt-4"><strong>Telepon:</strong> <span>+62 823 8207 8642 / +62 852 9839 9951</span></p>
                <p><strong>Email:</strong> <span>info@stai-syahriah.ac.id</span></p>
            </div>

        </div>
    </div>

    <div class="container copyright text-center mt-4">
        <p>© <span>Copyright</span> <strong class="px-1 sitename">Logis</strong> <span>All Rights Reserved</span>
        </p>
        <div class="credits">
            <!-- All the links in the footer should remain intact. -->
            <!-- You can delete the links only if you've purchased the pro version. -->
            <!-- Licensing information: https://bootstrapmade.com/license/ -->
            <!-- Purchase the pro version with working PHP/AJAX contact form: [buy-url] -->
            Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a> Distributed by <a
                href=“https://themewagon.com>ThemeWagon
        </div>
    </div>

</footer>