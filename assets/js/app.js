var app = angular.module('clauseApp', ['ngSanitize']);

app.controller('ClauseController', function($scope, $http) {

    $scope.inputText     = '';
    $scope.docType       = 'unknown';
    $scope.result        = null;
    $scope.history       = [];
    $scope.loading       = false;
    $scope.darkMode      = false;
    $scope.highlighted   = '';
    $scope.viewMode      = 'raw';
    $scope.inputMode     = 'paste';
    $scope.uploadedFile  = null;
    $scope.extractedText = '';
    $scope.uploadError   = '';
    $scope.uploading     = false;

    // Dark mode toggle
    $scope.toggleDark = function() {
        $scope.darkMode = !$scope.darkMode;
        document.body.classList.toggle('dark', $scope.darkMode);
    };

    // Load history on startup
    $scope.loadHistory = function() {
        $http.get('backend/history.php?token=' + window.SESSION_TOKEN)
            .then(function(res) {
                $scope.history = res.data;
            });
    };
    $scope.loadHistory();

    // Handle paste event explicitly
    $scope.handlePaste = function($event) {
        setTimeout(function() {
            var val = document.querySelector('.input-area');
            if (val) {
                $scope.$apply(function() {
                    $scope.inputText = val.value;
                });
            }
        }, 100);
    };

    // Build highlighted HTML from result
    $scope.buildHighlight = function() {
        if (!$scope.result || !$scope.inputText) return;

        var text    = $scope.inputText;
        var flagged = $scope.result.flagged;

        var safe = text
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;');

        flagged.forEach(function(f) {
            var colorClass = f.flag_color === 'red'
                ? 'hl-red'
                : f.flag_color === 'amber'
                ? 'hl-amber'
                : 'hl-green';

            var escapedSentence = f.sentence
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;');

            var replacement =
                '<mark class="hl-mark ' + colorClass + '">' +
                escapedSentence +
                '<span class="hl-tag">' + f.category + ' — Risk: ' + f.risk_score + '/10</span>' +
                '</mark>';

            safe = safe.replace(escapedSentence, replacement);
        });

        $scope.highlighted = safe;
    };

    // Main analyse function
    $scope.analyse = function() {

        // Fallback: read directly from DOM if AngularJS missed the paste
        if ($scope.inputMode === 'paste') {
            var domVal = document.querySelector('.input-area');
            if (domVal && domVal.value.trim().length > 0) {
                $scope.inputText = domVal.value;
            }
        }

        if (!$scope.inputText || $scope.inputText.trim().length < 20) {
            alert('Please paste some text or upload a file first.');
            return;
        }

        $scope.loading     = true;
        $scope.result      = null;
        $scope.highlighted = '';
        $scope.viewMode    = 'raw';

        $.ajax({
            url: 'backend/scan.php',
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({
                text:     $scope.inputText,
                doc_type: $scope.docType,
                token:    window.SESSION_TOKEN
            }),
            success: function(data) {
                $scope.$apply(function() {
                    $scope.result   = data;
                    $scope.loading  = false;
                    $scope.viewMode = 'highlight';
                });

                $scope.buildHighlight();
                $scope.loadHistory();

                // Animate progress bar
                setTimeout(function() {
                    var bar = document.getElementById('score-bar');
                    if (bar) bar.style.width = data.overall_score + '%';
                }, 150);

                // Smooth scroll to results
                $('html, body').animate({
                    scrollTop: $('.score-panel').offset().top - 20
                }, 400);
            },
            error: function() {
                $scope.$apply(function() {
                    $scope.loading = false;
                });
                alert('Something went wrong. Check your server.');
            }
        });
    };

    // Score CSS class
    $scope.scoreClass = function() {
        if (!$scope.result) return '';
        var s = $scope.result.overall_score;
        return s >= 70 ? 'high' : s >= 40 ? 'mid' : 'low';
    };

    // Badge CSS class
    $scope.badgeClass = function() {
        if (!$scope.result) return '';
        var s = $scope.result.overall_score;
        return s >= 70 ? 'bg-danger' : s >= 40 ? 'bg-warning text-dark' : 'bg-success';
    };

    // Severity summary
    $scope.severitySummary = function() {
        if (!$scope.result) return { high: 0, medium: 0, low: 0 };
        var summary = { high: 0, medium: 0, low: 0 };
        $scope.result.flagged.forEach(function(f) {
            if (f.risk_score >= 7)      summary.high++;
            else if (f.risk_score >= 5) summary.medium++;
            else                        summary.low++;
        });
        return summary;
    };

    // Copy plain text report
    $scope.copyReport = function($event) {
        $event.preventDefault();
        if (!$scope.result) return;
        var text = 'LegalLens Report\n';
        text += '================\n';
        text += 'Risk Score: ' + $scope.result.overall_score + '/100 (' + $scope.result.risk_level + ')\n';
        text += 'Clauses Flagged: ' + $scope.result.total_flags + '\n\n';
        $scope.result.flagged.forEach(function(f, i) {
            text += (i + 1) + '. [' + f.category + '] Risk: ' + f.risk_score + '/10\n';
            text += '   "' + f.sentence + '"\n';
            text += '   Meaning: ' + f.plain_english + '\n\n';
        });
        navigator.clipboard.writeText(text).then(function() {
            alert('Report copied to clipboard!');
        });
    };

    // Print report
    $scope.printReport = function() {
        window.print();
    };

    // Clear everything
    $scope.clearAll = function() {
        $scope.inputText     = '';
        $scope.result        = null;
        $scope.docType       = 'unknown';
        $scope.highlighted   = '';
        $scope.viewMode      = 'raw';
        $scope.uploadedFile  = null;
        $scope.extractedText = '';
        $scope.uploadError   = '';
        $scope.inputMode     = 'paste';
        $('#upload-placeholder').show();
        $('#upload-preview').hide();
        $('#upload-error-box').hide();
        var fi = document.getElementById('file-input');
        if (fi) fi.value = '';
    };

});

// ── FILE UPLOAD — handled with pure jQuery outside AngularJS ──
$(document).ready(function() {

    // Click upload box to open file picker
    $(document).on('click', '#upload-box', function() {
        $('#file-input').click();
    });

    // Drag over
    $(document).on('dragover', '#upload-box', function(e) {
        e.preventDefault();
        $(this).addClass('drag-over');
    });

    // Drag leave
    $(document).on('dragleave', '#upload-box', function() {
        $(this).removeClass('drag-over');
    });

    // Drop
    $(document).on('drop', '#upload-box', function(e) {
        e.preventDefault();
        $(this).removeClass('drag-over');
        var file = e.originalEvent.dataTransfer.files[0];
        if (file) processFile(file);
    });

    // File input change
    $(document).on('change', '#file-input', function() {
        var file = this.files[0];
        if (file) processFile(file);
    });

    function processFile(file) {
        // Show preview
        $('#upload-placeholder').show();
        $('#upload-preview').show();
        $('#upload-error-box').hide();

        // Set icon based on type
        var ext  = file.name.split('.').pop().toLowerCase();
        var icon = ext === 'pdf' ? '📕' : (ext === 'docx' || ext === 'doc') ? '📘' : '📄';
        $('#upload-icon').text(icon);
        $('#upload-name').text(file.name);

        var size = file.size > 1024 * 1024
            ? (file.size / 1024 / 1024).toFixed(1) + ' MB'
            : (file.size / 1024).toFixed(0) + ' KB';
        $('#upload-size').text(size);
        $('#upload-status').text('Extracting text...');
        $('#upload-placeholder').hide();

        // Send to backend
        var formData = new FormData();
        formData.append('document', file);

        $.ajax({
            url: 'backend/extract.php',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(data) {
                if (data.error) {
                    $('#upload-status').text('');
                    $('#upload-error-box').text('⚠️ ' + data.error).show();
                    $('#upload-placeholder').show();
                    $('#upload-preview').hide();
                } else {
                    $('#upload-status').text(
                        '✓ ' + data.word_count + ' words extracted — ready to analyse'
                    );
                    // Push extracted text into AngularJS scope
                    var scope = angular.element(document.body).scope();
                    scope.$apply(function() {
                        scope.inputText     = data.text;
                        scope.extractedText = data.text;
                        scope.uploadError   = '';
                    });
                }
            },
            error: function() {
                $('#upload-error-box').text('⚠️ Upload failed. Please try again.').show();
                $('#upload-placeholder').show();
                $('#upload-preview').hide();
            }
        });
    }
});