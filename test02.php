
<!DOCTYPE html>
<html lang="en">
... (rest of your HTML header and body) ...
<body>
    <div class="content">
        <div class="card-list-wrapper">
            <div class="row g-3">
                <div class="col-md-3 menu-content text-center mt-6 d-none d-md-block">
                    <div class="d-flex justify-content-center align-items-center">
                        <div class="position-relative profile-container">
                            <img src="<?php echo htmlspecialchars($profile_image_path); ?>" alt="Profile"
                                class="img-fluid rounded-circle w-100 h-100 object-fit-cover" id="profileImagePreview" />
                            <label for="profileImageInput" class="camera-icon">
                                <i class="fa fa-camera fs-5 text-secondary"></i>
                            </label>
                            <input type="file" id="profileImageInput" name="profile_image" style="display: none;" accept="image/*" />
                        </div>
                    </div>
                    <div id="nickname-display" class="mt-4 fs-3">
                        <?php echo htmlspecialchars($data_boxing['nickname'] ?? 'ฉายา'); ?>
                    </div>
... (rest of your menu) ...
                <div class="col-12 col-md-9">
                    <div class="border border-secondary rounded-4 p-3">
                        <?php if (isset($message_family) && !empty($message_family)): ?>
                            <div class="alert alert-info mt-3" role="alert">
                                <?php echo htmlspecialchars($message_family); ?>
                            </div>
                        <?php endif; ?>

                        <div class="form-section">
                            <form id="familyForm" method="POST" action="" enctype="multipart/form-data">
... (rest of your form inputs) ...
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
... (rest of your HTML body) ...
    <script>
    // Image preview script
    document.addEventListener("DOMContentLoaded", function() {
        const imageInput = document.getElementById('profileImageInput');
        const imagePreview = document.getElementById('profileImagePreview');

        imageInput.addEventListener('change', function(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    imagePreview.src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        });
    });
    </script>
</body>
</html>