<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.0.js"></script>

<script>
    // Global variable untuk menyimpan ID hero yang sedang aktif di modal
    let activeHeroId = 0;
    const heroModal = new bootstrap.Modal(document.getElementById('heroModal'));

    // Fungsi untuk menampilkan modal dalam mode DETAIL
    function showViewModal(heroId) {
        activeHeroId = heroId;
        $.ajax({
            url: `api/api_get_hero.php?id=${heroId}`,
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    const hero = response.hero;
                    const imageUrl = `assets/img/heroes/${hero.heroImageFile}`;

                    $('#heroModalLabel').text(hero.heroNama);
                    $('#viewHeroImage').attr('src', imageUrl);
                    $('#viewHeroRole').text(hero.heroRole);
                    $('#viewHeroSpecialty').text(hero.heroSpecialty);
                    $('#viewHeroHp').text(hero.heroHp);
                    $('#viewHeroAttack').text(hero.heroPhysicalAttack);
                    // ... isi semua data view lainnya

                    // Ganti ke mode view
                    $('#modalViewContent').show();
                    $('#modalEditForm').hide();
                    $('#footerViewButtons').show();
                    $('#footerEditButtons').hide();

                    heroModal.show();
                } else {
                    Swal.fire('Error!', response.message, 'error');
                }
            }
        });
    }

    // Fungsi untuk menampilkan modal dalam mode EDIT
    function showEditModal(heroId) {
        activeHeroId = heroId;
        $.ajax({
            url: `api/api_get_hero.php?id=${heroId}`,
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    const hero = response.hero;
                    $('#heroModalLabel').text(`Edit: ${hero.heroNama}`);
                    // Isi form
                    $('#editHeroId').val(hero.heroId);
                    $('#editHeroNama').val(hero.heroNama);
                    $('#editHeroRole').val(hero.heroRole);
                    $('#editHeroSpecialty').val(hero.heroSpecialty);
                    $('#editHeroHp').val(hero.heroHp);
                    $('#editHeroPhysicalAttack').val(hero.heroPhysicalAttack);
                    $('#editHeroPhysicalDefense').val(hero.heroPhysicalDefense);
                    $('#editHeroMovementSpeed').val(hero.heroMovementSpeed);

                    // Ganti ke mode edit
                    $('#modalViewContent').hide();
                    $('#modalEditForm').show();
                    $('#footerViewButtons').hide();
                    $('#footerEditButtons').show();

                    heroModal.show();
                } else {
                    Swal.fire('Error!', response.message, 'error');
                }
            }
        });
    }

    $(document).ready(function() {
        // --- EVENT HANDLERS ---

        // Tombol TAMBAH HERO BARU diklik
        $('#addHeroButton').on('click', function() {
            Swal.fire({
                title: 'Buat Hero Baru?',
                text: "Sebuah draf hero baru akan dibuat dan Anda akan langsung masuk ke mode edit.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, buat sekarang!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Membuat Draf...',
                        allowOutsideClick: false,
                        didOpen: () => { Swal.showLoading() }
                    });

                    $.ajax({
                        url: 'api/api_tambah_hero.php',
                        type: 'POST',
                        dataType: 'json',
                        success: function(response) {
                            if (response.status === 'success') {
                                Swal.close();
                                // Tambahkan kartu baru ke galeri secara dinamis
                                const newHero = response.hero;
                                const imageUrl = `assets/img/heroes/${newHero.heroImageFile}`;
                                const newCardHtml = `
                                <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 mb-4 hero-card-wrapper" id="hero-card-${newHero.heroId}">
                                    <div class="card h-100 shadow-sm border-0 text-center card-hover" style="cursor: pointer;" onclick="showViewModal(${newHero.heroId})">
                                        <img src="${imageUrl}" class="card-img-top" alt="${newHero.heroNama}" style="height: 150px; object-fit: cover; object-position: center top;">
                                        <div class="card-body py-2 px-1">
                                            <h6 class="card-title font-weight-bold text-gray-800 mb-0" style="font-size: 0.9rem;">${newHero.heroNama}</h6>
                                        </div>
                                    </div>
                                </div>`;
                                $('#heroGridContainer').prepend(newCardHtml);
                                // Buka modal dalam mode edit untuk hero baru
                                showEditModal(newHero.heroId);
                            } else {
                                Swal.fire('Error!', response.message, 'error');
                            }
                        }
                    });
                }
            });
        });

        // Tombol EDIT di dalam modal diklik
        $('#editButton').on('click', function() {
            showEditModal(activeHeroId);
        });

        // Form EDIT di-submit
        $('#modalEditForm').on('submit', function(e) {
            e.preventDefault();
            var formData = $(this).serialize();

            Swal.fire({
                title: 'Menyimpan Perubahan...',
                allowOutsideClick: false,
                didOpen: () => { Swal.showLoading() }
            });

            $.ajax({
                url: 'api/api_update_hero.php',
                type: 'POST',
                data: formData,
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        heroModal.hide();
                        Swal.fire('Berhasil!', response.message, 'success');
                        // Update kartu di galeri (opsional, untuk refresh data)
                        // Anda bisa me-reload halaman atau update kartu secara spesifik
                        location.reload(); // Cara paling mudah untuk refresh data
                    } else {
                        Swal.fire('Error!', response.message, 'error');
                    }
                }
            });
        });

        // Tombol HAPUS di dalam modal diklik
        $('#deleteButtonView').on('click', function() {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Hero yang dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: 'api/api_hapus_hero.php',
                        type: 'POST',
                        data: { id: activeHeroId },
                        dataType: 'json',
                        success: function(response) {
                            if (response.status === 'success') {
                                heroModal.hide();
                                Swal.fire('Dihapus!', 'Hero telah berhasil dihapus.', 'success');
                                // Hapus kartu dari tampilan
                                $(`#hero-card-${activeHeroId}`).remove();
                            } else {
                                Swal.fire('Error!', response.message, 'error');
                            }
                        }
                    });
                }
            })
        });

    });
</script>
</body>
</html>