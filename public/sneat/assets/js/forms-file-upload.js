!function() {
  // Template untuk preview Dropzone
  var previewTemplate = `
      <div class="dz-preview dz-file-preview">
          <div class="dz-details">
              <div class="dz-thumbnail">
                  <img data-dz-thumbnail>
                  <span class="dz-nopreview">No preview</span>
                  <div class="dz-success-mark"></div>
                  <div class="dz-error-mark"></div>
                  <div class="dz-error-message"><span data-dz-errormessage></span></div>
                  <div class="progress">
                      <div class="progress-bar progress-bar-primary" role="progressbar" aria-valuemin="0" aria-valuemax="100" data-dz-uploadprogress></div>
                  </div>
              </div>
              <div class="dz-filename" data-dz-name></div>
              <div class="dz-size" data-dz-size></div>
          </div>
      </div>`;

  // Inisialisasi untuk #dropzone-basic
  var dropzoneBasic = document.querySelector("#dropzone-basic");
  if (dropzoneBasic) {
      new Dropzone(dropzoneBasic, {
          previewTemplate: previewTemplate,
          parallelUploads: 1,
          maxFilesize: 3, // dalam MB
          addRemoveLinks: true,
          maxFiles: 1 // Maksimal satu file
      });
  }

    // Inisialisasi untuk #dropzone-basic-video
    var dropzoneBasicVideo = document.querySelector("#dropzone-basic-video");
  var fileCountVideoLabel = document.getElementById('file-count-video');
    if (dropzoneBasicVideo) {
        new Dropzone(dropzoneBasicVideo, {
            previewTemplate: previewTemplate,
            parallelUploads: 1,
            maxFilesize: 10, // dalam MB
            addRemoveLinks: true,
            maxFiles: 1, // Maksimal satu file
            acceptedFiles: 'video/*',

          init: function() {
            var dz = this;

            // Event listener ketika file ditambahkan
            dz.on('addedfile', function() {
                fileCount++;
                fileCountVideoLabel.textContent = fileCount + " / 1"; // Update label dengan jumlah file
            });

            // Event listener ketika file dihapus
            dz.on('removedfile', function() {
                fileCount--;
                fileCountVideoLabel.textContent = fileCount + " / 1";  // Update label dengan jumlah file
            });
        }
        });
    }

  // Inisialisasi untuk #dropzone-multi
  var dropzoneMulti = document.querySelector("#dropzone-multi");
  var fileCountLabel = document.getElementById('file-count');
  var fileCount = 0;
  if (dropzoneMulti) {
      new Dropzone(dropzoneMulti, {
          previewTemplate: previewTemplate,
          parallelUploads: 1,
          maxFilesize: 3, // dalam MB
          addRemoveLinks: true,
          maxFiles: 9, // Maksimal 9 file
          init: function() {
            var dz = this;

            // Event listener ketika file ditambahkan
            dz.on('addedfile', function() {
                fileCount++;
                fileCountLabel.textContent = fileCount + " / 9"; // Update label dengan jumlah file
            });

            // Event listener ketika file dihapus
            dz.on('removedfile', function() {
                fileCount--;
                fileCountLabel.textContent = fileCount + " / 9";  // Update label dengan jumlah file
            });
        }
      });
  }
}();
