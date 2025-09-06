<?php
$pageTitle = "Manajemen Hero";
require_once 'layout/header.php';
$query = "SELECT * FROM heroes ORDER BY heroNama ASC";
$stmt = $pdo->query($query);
?>
    <main class="content-area">
        <div class="container-fluid">
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800">Galeri Hero</h1>
                <button id="addHeroButton" class="btn btn-sm btn-primary shadow-sm">
                    <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Hero Baru
                </button>
            </div>
            <div class="row" id="heroGridContainer">
                <?php while($hero = $stmt->fetch()): ?>
                    <?php
                    $imagePath = 'assets/img/heroes/' . htmlspecialchars($hero['heroImageFile']);
                    $imageUrl = file_exists($imagePath) ? $imagePath : 'assets/img/default_hero.png';
                    ?>
                    <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 mb-4 hero-card-wrapper" id="hero-card-<?php echo $hero['heroId']; ?>">
                        <div class="card h-100 shadow-sm border-0 text-center card-hover"
                             style="cursor: pointer;"
                             onclick="showViewModal(<?php echo $hero['heroId']; ?>)">
                            <img src="<?php echo $imageUrl; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($hero['heroNama']); ?>" style="height: 150px; object-fit: cover; object-position: center top;">
                            <div class="card-body py-2 px-1">
                                <h6 class="card-title font-weight-bold text-gray-800 mb-0" style="font-size: 0.9rem;"><?php echo htmlspecialchars($hero['heroNama']); ?></h6>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </main>

    <div class="modal fade" id="heroModal" tabindex="-1" aria-labelledby="heroModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title font-weight-bold text-gray-800" id="heroModalLabel">Detail Hero</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">

                    <div id="modalViewContent">
                        <div class="row">
                            <div class="col-md-5">
                                <img id="viewHeroImage" src="" class="img-fluid rounded shadow-sm w-100">
                            </div>
                            <div class="col-md-7">
                                <h4><span id="viewHeroRole" class="badge bg-primary"></span> <span id="viewHeroSpecialty" class="badge bg-info"></span></h4>
                                <hr>
                                <h6 class="font-weight-bold mt-3">Base Stats (Level 1)</h6>
                                <div class="row">
                                    <div class="col-6"><i class="fas fa-heart text-danger me-2"></i> HP: <strong id="viewHeroHp"></strong></div>
                                    <div class="col-6"><i class="fas fa-gavel text-warning me-2"></i> Attack: <strong id="viewHeroAttack"></strong></div>
                                    <div class="col-6"><i class="fas fa-shield-alt text-primary me-2"></i> Defense: <strong id="viewHeroDefense"></strong></div>
                                    <div class="col-6"><i class="fas fa-running text-success me-2"></i> Speed: <strong id="viewHeroSpeed"></strong></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <form id="modalEditForm" style="display: none;">
                        <input type="hidden" id="editHeroId" name="heroId">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="editHeroNama" class="form-label">Nama Hero</label>
                                <input type="text" class="form-control" id="editHeroNama" name="heroNama" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editHeroRole" class="form-label">Role</label>
                                <input type="text" class="form-control" id="editHeroRole" name="heroRole">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="editHeroSpecialty" class="form-label">Spesialisasi</label>
                            <input type="text" class="form-control" id="editHeroSpecialty" name="heroSpecialty">
                        </div>
                        <hr>
                        <h6 class="font-weight-bold">Base Stats</h6>
                        <div class="row">
                            <div class="col-md-3 mb-3"><label for="editHeroHp" class="form-label">HP</label><input type="number" class="form-control" id="editHeroHp" name="heroHp"></div>
                            <div class="col-md-3 mb-3"><label for="editHeroPhysicalAttack" class="form-label">Attack</label><input type="number" class="form-control" id="editHeroPhysicalAttack" name="heroPhysicalAttack"></div>
                            <div class="col-md-3 mb-3"><label for="editHeroPhysicalDefense" class="form-label">Defense</label><input type="number" class="form-control" id="editHeroPhysicalDefense" name="heroPhysicalDefense"></div>
                            <div class="col-md-3 mb-3"><label for="editHeroMovementSpeed" class="form-label">Speed</label><input type="number" class="form-control" id="editHeroMovementSpeed" name="heroMovementSpeed"></div>
                        </div>
                    </form>

                </div>
                <div class="modal-footer border-0">
                    <div id="footerViewButtons">
                        <button type="button" class="btn btn-danger" id="deleteButtonView"><i class="fas fa-trash"></i> Hapus</button>
                        <button type="button" class="btn btn-warning" id="editButton"><i class="fas fa-edit"></i> Edit</button>
                    </div>
                    <div id="footerEditButtons" style="display: none;">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" form="modalEditForm" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Perubahan</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php require_once 'layout/footer.php'; ?>