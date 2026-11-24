@extends('layouts.public')

@section('title', 'Jelajah Cirebon — Cerita yang Tinggal')

@section('content')
            <section id="atas" class="relative isolate overflow-hidden border-b border-[#173d36]/10" data-enter>
                <div class="mx-auto grid min-h-[calc(100svh-81px)] max-w-7xl items-center gap-12 px-5 py-16 sm:px-8 lg:grid-cols-[0.9fr_1.1fr] lg:gap-16 lg:px-10 lg:py-20">
                    <div class="max-w-xl">
                        <p class="mb-6 inline-flex items-center gap-3 text-xs font-bold uppercase tracking-[0.24em] text-[#a34b34]">
                            <span class="h-px w-10 bg-[#d76642]"></span>
                            Kota pesisir, cerita tak bertepi
                        </p>
                        <h1 class="font-serif text-5xl font-medium leading-[0.98] tracking-[-0.04em] text-[#173d36] sm:text-6xl lg:text-8xl">
                            Cirebon, <span class="text-[#d76642]">lebih dekat</span> dari yang kamu kira.
                        </h1>
                        <p class="mt-7 max-w-lg text-lg leading-8 text-[#4b665f]">
                            Temukan jejak sejarah, karya budaya, rasa khas, dan tempat-tempat yang membuat Cirebon selalu punya alasan untuk dikunjungi kembali.
                        </p>
                        <div class="mt-9 flex flex-col gap-3 sm:flex-row">
                            <a href="#jelajah" class="inline-flex min-h-12 items-center justify-center rounded-full bg-[#d76642] px-6 py-3 text-sm font-bold text-[#fffaf2] transition hover:-translate-y-0.5 hover:bg-[#bd5738] focus:outline-none focus:ring-2 focus:ring-[#173d36] focus:ring-offset-2 focus:ring-offset-[#f5efe5]">
                                Temukan tempat pilihan
                                
                            </a>
                            <a href="#cerita" class="inline-flex min-h-12 items-center justify-center rounded-full border border-[#173d36]/20 px-6 py-3 text-sm font-bold text-[#173d36] transition hover:-translate-y-0.5 hover:border-[#d76642] hover:text-[#a34b34] focus:outline-none focus:ring-2 focus:ring-[#d76642] focus:ring-offset-2 focus:ring-offset-[#f5efe5]">
                                Kenali Cirebon
                            </a>
                        </div>
                        <div class="mt-12 flex flex-wrap gap-x-8 gap-y-3 border-t border-[#173d36]/15 pt-5 text-sm text-[#4b665f]">
                            <span><strong class="font-serif text-2xl text-[#173d36]">2</strong> wilayah</span>
                            <span><strong class="font-serif text-2xl text-[#173d36]">1</strong> cerita bersama</span>
                            <span><strong class="font-serif text-2xl text-[#173d36]">∞</strong> alasan pulang</span>
                        </div>
                    </div>

                    <div class="relative min-h-[460px] sm:min-h-[560px] lg:min-h-[650px]">
                        <div class="absolute right-0 top-0 h-[82%] w-[78%] overflow-hidden rounded-[10rem_10rem_1.5rem_1.5rem] bg-[#c9a978] shadow-2xl shadow-[#173d36]/15">
                            <img src="https://images.unsplash.com/photo-1596402184320-417e7178b2cd?auto=format&fit=crop&w=1100&q=85" alt="Pemandangan matahari terbenam di kawasan pesisir" class="h-full w-full object-cover transition duration-700 hover:scale-105" loading="eager">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#173d36]/45 via-transparent to-transparent"></div>
                        </div>
                        <div class="absolute bottom-0 left-0 w-[52%] overflow-hidden rounded-2xl border-8 border-[#f5efe5] bg-[#c9a978] shadow-xl shadow-[#173d36]/15 sm:w-[45%]">
                            <img src="https://images.unsplash.com/photo-1577083552431-6e5fd01aa342?auto=format&fit=crop&w=700&q=85" alt="Detail motif batik berwarna biru dan cokelat" class="aspect-[4/5] w-full object-cover transition duration-700 hover:scale-105" loading="eager">
                        </div>
                        <div class="absolute bottom-12 right-0 rounded-2xl bg-[#fffaf2] px-5 py-4 shadow-xl shadow-[#173d36]/10 sm:right-4">
                            <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#a34b34]">Catatan perjalanan</p>
                            <p class="mt-1 font-serif text-lg text-[#173d36]">“Singgah sebentar,<br>pulang membawa cerita.”</p>
                        </div>
                        <span class="absolute left-1/2 top-7 hidden size-20 -translate-x-1/2 rounded-full border border-[#d76642]/40 sm:block" aria-hidden="true"></span>
                    </div>
                </div>
            </section>

            <section id="cerita" class="bg-[#fffaf2] py-24 sm:py-32">
                <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-10">
                    <div class="grid gap-12 lg:grid-cols-[0.8fr_1.2fr] lg:items-end">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[0.24em] text-[#a34b34]">01 / Cerita Cirebon</p>
                            <h2 class="mt-5 max-w-md font-serif text-4xl leading-tight tracking-[-0.03em] text-[#173d36] sm:text-5xl">Satu kota, banyak lapisan cerita.</h2>
                        </div>
                        <p class="max-w-2xl text-lg leading-8 text-[#4b665f]">Di antara pesisir utara dan jalur sejarah Jawa, Cirebon tumbuh sebagai ruang pertemuan. Warisan keraton, tradisi yang hidup, dan kreativitas warganya membentuk karakter yang tidak bisa ditemukan di tempat lain.</p>
                    </div>
                    <div class="mt-16 grid gap-5 md:grid-cols-3">
                        <article class="group border-t-2 border-[#d76642] pt-5 transition hover:-translate-y-1">
                            <p class="font-serif text-5xl text-[#d76642]">01</p>
                            <h3 class="mt-8 font-serif text-2xl text-[#173d36]">Warisan yang hidup</h3>
                            <p class="mt-3 leading-7 text-[#4b665f]">Dari keraton hingga tari topeng, tradisi hadir bukan sekadar masa lalu.</p>
                        </article>
                        <article class="group border-t-2 border-[#173d36] pt-5 transition hover:-translate-y-1">
                            <p class="font-serif text-5xl text-[#173d36]">02</p>
                            <h3 class="mt-8 font-serif text-2xl text-[#173d36]">Rasa yang berkarakter</h3>
                            <p class="mt-3 leading-7 text-[#4b665f]">Empal gentong, nasi jamblang, dan tahu gejrot punya cerita di setiap suapan.</p>
                        </article>
                        <article class="group border-t-2 border-[#c9a978] pt-5 transition hover:-translate-y-1">
                            <p class="font-serif text-5xl text-[#a34b34]">03</p>
                            <h3 class="mt-8 font-serif text-2xl text-[#173d36]">Ruang untuk singgah</h3>
                            <p class="mt-3 leading-7 text-[#4b665f]">Destinasi pesisir, sejarah, religi, hingga ruang kreatif menunggu dijelajahi.</p>
                        </article>
                    </div>
                </div>
            </section>

            <section id="jelajah" class="bg-[#173d36] py-24 text-[#fffaf2] sm:py-32">
                <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-10">
                    <div class="flex flex-col justify-between gap-8 sm:flex-row sm:items-end">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[0.24em] text-[#e8b78f]">02 / Pilihan perjalanan</p>
                            <h2 class="mt-5 max-w-xl font-serif text-4xl leading-tight tracking-[-0.03em] sm:text-5xl">Mulai dari tempat yang paling ingin kamu kenal.</h2>
                        </div>
                        <a href="#jelajah" class="inline-flex shrink-0 items-center gap-2 self-start rounded-full border border-[#fffaf2]/30 px-5 py-3 text-sm font-semibold text-[#fffaf2] transition hover:-translate-y-0.5 hover:border-[#e8b78f] hover:text-[#e8b78f] sm:self-auto">Lihat semua tempat </a>
                    </div>
                    <div class="mt-14 grid gap-5 md:grid-cols-3">
                        <a href="#jelajah" class="group relative min-h-[440px] overflow-hidden rounded-2xl bg-[#315b53] md:col-span-2">
                            <img src="https://images.unsplash.com/photo-1564507592333-c60657eea523?auto=format&fit=crop&w=1300&q=85" alt="Bangunan bersejarah dengan arsitektur tradisional" class="absolute inset-0 h-full w-full object-cover transition duration-700 group-hover:scale-105" loading="lazy">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#102e29] via-[#173d36]/20 to-transparent"></div>
                            <div class="absolute inset-x-0 bottom-0 p-7 sm:p-9">
                                <span class="inline-flex rounded-full bg-[#fffaf2]/15 px-3 py-1 text-xs font-semibold uppercase tracking-[0.18em] text-[#fffaf2] backdrop-blur">Sejarah & arsitektur</span>
                                <h3 class="mt-4 font-serif text-3xl text-[#fffaf2] sm:text-4xl">Menelusuri jejak keraton</h3>
                                <p class="mt-2 max-w-md text-sm leading-6 text-[#fffaf2]/75">Kenali ruang-ruang yang menyimpan pertemuan budaya Cirebon.</p>
                            </div>
                        </a>
                        <div class="grid gap-5">
                            <a href="#jelajah" class="group relative min-h-[210px] overflow-hidden rounded-2xl bg-[#c9a978]">
                                <img src="https://images.unsplash.com/photo-1548013146-72479768bada?auto=format&fit=crop&w=900&q=85" alt="Suasana tempat ibadah dengan arsitektur megah" class="absolute inset-0 h-full w-full object-cover transition duration-700 group-hover:scale-105" loading="lazy">
                                <div class="absolute inset-0 bg-gradient-to-t from-[#102e29]/80 to-transparent"></div>
                                <h3 class="absolute bottom-5 left-5 font-serif text-2xl text-[#fffaf2]">Ruang untuk merenung</h3>
                            </a>
                            <a href="#rasa" class="group relative min-h-[210px] overflow-hidden rounded-2xl bg-[#d76642]">
                                <img src="https://images.unsplash.com/photo-1515003197210-e0cd71810b5f?auto=format&fit=crop&w=900&q=85" alt="Hidangan tradisional tersaji di atas meja" class="absolute inset-0 h-full w-full object-cover transition duration-700 group-hover:scale-105" loading="lazy">
                                <div class="absolute inset-0 bg-gradient-to-t from-[#102e29]/80 to-transparent"></div>
                                <h3 class="absolute bottom-5 left-5 font-serif text-2xl text-[#fffaf2]">Mencari rasa lokal</h3>
                            </a>
                        </div>
                    </div>
                </div>
            </section>

            <section id="rasa" class="bg-[#f5efe5] py-24 sm:py-32">
                <div class="mx-auto grid max-w-7xl gap-12 px-5 sm:px-8 lg:grid-cols-[1fr_0.85fr] lg:items-center lg:px-10">
                    <div class="relative min-h-[480px] overflow-hidden rounded-[2rem] bg-[#d9b983]">
                        <img src="https://images.unsplash.com/photo-1552566626-52f8b828add9?auto=format&fit=crop&w=1100&q=85" alt="Meja makan dengan hidangan dan suasana hangat" class="absolute inset-0 h-full w-full object-cover transition duration-700 hover:scale-105" loading="lazy">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#173d36]/50 to-transparent"></div>
                        <div class="absolute bottom-6 left-6 rounded-xl bg-[#fffaf2] px-5 py-4 sm:bottom-8 sm:left-8">
                            <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#a34b34]">Rasa lokal</p>
                            <p class="mt-1 font-serif text-xl text-[#173d36]">Makan adalah cara<br>paling hangat untuk mengenal.</p>
                        </div>
                    </div>
                    <div class="lg:pl-8">
                        <p class="text-xs font-bold uppercase tracking-[0.24em] text-[#a34b34]">03 / Dapur Cirebon</p>
                        <h2 class="mt-5 font-serif text-4xl leading-tight tracking-[-0.03em] text-[#173d36] sm:text-5xl">Cerita yang dimulai dari meja makan.</h2>
                        <p class="mt-6 text-lg leading-8 text-[#4b665f]">Ada memori yang hanya bisa dipahami lewat aroma. Jelajahi kuliner khas Cirebon dari warung legendaris hingga sajian rumahan yang diwariskan lintas generasi.</p>
                        <a href="#rasa" class="mt-8 inline-flex items-center gap-2 border-b-2 border-[#d76642] pb-2 text-sm font-bold text-[#173d36] transition hover:gap-4 hover:text-[#a34b34]">Jelajahi kuliner khas </a>
                    </div>
                </div>
            </section>

            <section id="agenda" class="border-t border-[#173d36]/10 bg-[#fffaf2] py-24 sm:py-32">
                <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-10">
                    <div class="flex flex-col justify-between gap-6 sm:flex-row sm:items-end">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[0.24em] text-[#a34b34]">04 / Kabar Cirebon</p>
                            <h2 class="mt-5 font-serif text-4xl tracking-[-0.03em] text-[#173d36] sm:text-5xl">Ada yang sedang berlangsung.</h2>
                        </div>
                        <a href="#agenda" class="inline-flex items-center gap-2 text-sm font-bold text-[#a34b34] transition hover:text-[#173d36]">Lihat semua agenda </a>
                    </div>
                    <div class="mt-14 divide-y divide-[#173d36]/10 border-y border-[#173d36]/10">
                        <a href="#agenda" class="group grid gap-4 py-7 transition hover:px-3 sm:grid-cols-[150px_1fr_auto] sm:items-center">
                            <p class="text-sm font-bold uppercase tracking-[0.16em] text-[#a34b34]">Segera hadir</p>
                            <h3 class="font-serif text-2xl text-[#173d36] transition group-hover:text-[#d76642]">Festival budaya dan ruang kreatif Cirebon</h3>
                            <span class="inline-flex size-6 text-[#d76642] transition group-hover:translate-x-1" aria-hidden="true"><svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7"></path><path d="M8 7h9v9"></path></svg></span>
                        </a>
                        <a href="#agenda" class="group grid gap-4 py-7 transition hover:px-3 sm:grid-cols-[150px_1fr_auto] sm:items-center">
                            <p class="text-sm font-bold uppercase tracking-[0.16em] text-[#a34b34]">Jelajah mingguan</p>
                            <h3 class="font-serif text-2xl text-[#173d36] transition group-hover:text-[#d76642]">Menyusuri sejarah di pusat kota</h3>
                            <span class="inline-flex size-6 text-[#d76642] transition group-hover:translate-x-1" aria-hidden="true"><svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7"></path><path d="M8 7h9v9"></path></svg></span>
                        </a>
                    </div>
                </div>
            </section>

@endsection
