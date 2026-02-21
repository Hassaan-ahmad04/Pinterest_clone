// Additional custom JavaScript can go here. 
// Most interactions are currently handled by Bootstrap or CSS hover states.

document.addEventListener("DOMContentLoaded", function () {
    console.log("Pinterest Clone Loaded Successfully.");

    // Auto-hide alert messages after 3 seconds
    setTimeout(function () {
        let alerts = document.querySelectorAll('.alert');
        alerts.forEach(function (alert) {
            let bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 3000);

    // Handle Image Modal Logic
    const imageModal = document.getElementById('imageModal');
    if (imageModal) {
        imageModal.addEventListener('show.bs.modal', function (event) {
            const triggerElement = event.relatedTarget;
            const imgSrc = triggerElement.getAttribute('data-img-src');
            const fileType = triggerElement.getAttribute('data-file-type') || 'image';

            // Update modal body content dynamically based on file_type
            const modalBody = imageModal.querySelector('.modal-body');
            if (fileType === 'video') {
                modalBody.innerHTML = `<video src="${imgSrc}" id="modalImg" class="img-fluid" style="max-height: 80vh; object-fit: contain;" autoplay controls loop playsinline></video>`;
            } else {
                modalBody.innerHTML = `<img src="${imgSrc}" id="modalImg" class="img-fluid" style="max-height: 80vh; object-fit: contain;" alt="Pin Media">`;
            }

            // Update modal download button link
            const modalDownloadBtn = imageModal.querySelector('#modalDownloadBtn');
            if (modalDownloadBtn) {
                // Remove href, use data-url for our Javascript downloader
                modalDownloadBtn.href = '#';
                modalDownloadBtn.setAttribute('data-url', imgSrc);

                if (fileType === 'video') {
                    modalDownloadBtn.setAttribute('data-name', 'pinterest_video.mp4');
                    modalDownloadBtn.innerHTML = 'Download video';
                } else {
                    modalDownloadBtn.setAttribute('data-name', 'pinterest_image.jpg');
                    modalDownloadBtn.innerHTML = 'Download image';
                }
            }

            // Update modal copy link button
            const modalCopyBtn = imageModal.querySelector('.modal-copy-btn');
            if (modalCopyBtn) {
                // Since this is local, we'll just put the image src or a dummy link
                modalCopyBtn.setAttribute('data-link', window.location.origin + '/' + imgSrc);
            }

            // Update modal pin ID for profile.php delete form
            const modalPinId = imageModal.querySelector('#modalPinId');
            if (modalPinId && triggerElement.hasAttribute('data-pin-id')) {
                modalPinId.value = triggerElement.getAttribute('data-pin-id');
            }
        });

        imageModal.addEventListener('hidden.bs.modal', function () {
            // Clean out the inner HTML completely when closed to immediately kill any playing audio/video
            const modalBody = imageModal.querySelector('.modal-body');
            modalBody.innerHTML = '';
        });
    }

    // Stop propagation on overlay buttons so clicking them doesn't open the modal
    const overlayInteractables = document.querySelectorAll('.pin-overlay button, .pin-overlay a');
    overlayInteractables.forEach(function (el) {
        el.addEventListener('click', function (e) {
            e.stopPropagation();
            // If it's the delete form submit button, we still want it to actually submit the form, 
            // but we don't want the parent modal to trigger.
            // A standard stopPropagation() is enough, but e.preventDefault() was being called elsewhere or inherently blocked.
        });
    });

    // Handle Delete Form Confirmation and Submission explicitly
    const deleteForms = document.querySelectorAll('.pin-overlay form');
    deleteForms.forEach(function (form) {
        form.addEventListener('click', function (e) {
            e.stopPropagation(); // Stop modal
        });

        form.addEventListener('submit', function (e) {
            // Let the form submit naturally to delete_action.php if confirm is true
            if (!confirm('Are you sure you want to delete this pin?')) {
                e.preventDefault();
            }
        });
    });

    // Handle "Save" button dummy toggle
    const saveBtns = document.querySelectorAll('.save-btn');
    saveBtns.forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            if (btn.innerText.trim() === "Save") {
                btn.innerText = "Saved";
                btn.classList.remove('btn-danger');
                btn.classList.add('btn-dark');
                btn.style.backgroundColor = '#111';
            } else {
                btn.innerText = "Save";
                btn.classList.remove('btn-dark');
                btn.classList.add('btn-danger');
                btn.style.backgroundColor = '#e60023';
            }
        });
    });

    // Handle "Copy Link" / Share buttons
    const copyBtns = document.querySelectorAll('.copy-link-btn');
    copyBtns.forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            const linkToCopy = btn.getAttribute('data-link') || window.location.href;
            navigator.clipboard.writeText(linkToCopy).then(() => {
                alert('Link copied to clipboard!');
            }).catch(err => {
                console.error('Failed to copy text: ', err);
            });
        });
    });

    // Handle Heart dummy toggle in modal
    const heartBtns = document.querySelectorAll('.heart-btn');
    heartBtns.forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            const icon = btn.querySelector('i');
            if (icon.classList.contains('bi-heart')) {
                icon.classList.remove('bi-heart');
                icon.classList.add('bi-heart-fill');
                icon.style.color = '#e60023';
            } else {
                icon.classList.remove('bi-heart-fill');
                icon.classList.add('bi-heart');
                icon.style.color = ''; // Reset to default
            }
        });
    });

    // --- NEW: Force Download via Fetch (Bypass CORS open-in-new-tab) ---
    // Use event delegation because pins can be generated dynamically
    document.body.addEventListener('click', function (e) {
        // Find if we clicked the download button or its child icon
        const btn = e.target.closest('.js-download-btn');
        if (btn) {
            e.preventDefault();
            e.stopPropagation(); // Stop modal from opening if clicked on grid

            const imageUrl = btn.getAttribute('data-url');
            const fileName = btn.getAttribute('data-name') || 'pinterest_image.jpg';

            if (!imageUrl) return;

            // Fetch the image as a Blob
            fetch(imageUrl)
                .then(response => response.blob())
                .then(blob => {
                    // Create a temporary object URL for the blob
                    const blobUrl = window.URL.createObjectURL(blob);

                    // Create a hidden temporary anchor tag
                    const a = document.createElement('a');
                    a.style.display = 'none';
                    a.href = blobUrl;
                    a.download = fileName; // Force download attribute

                    // Append, click, and cleanup
                    document.body.appendChild(a);
                    a.click();
                    window.URL.revokeObjectURL(blobUrl);
                    document.body.removeChild(a);
                })
                .catch(err => {
                    console.error('Error downloading image:', err);
                    // Fallback to standard open in new tab if JS fetch fails (e.g., strict CORS on server)
                    window.open(imageUrl, '_blank');
                });
        }
    });

    // --- NEW: Pixabay Search & Autocomplete Integration ---
    const searchForm = document.getElementById('searchForm');
    const searchInput = document.getElementById('searchInput');
    const searchSuggestions = document.getElementById('searchSuggestions');
    const suggestionList = document.getElementById('suggestionList');
    const pinGrid = document.getElementById('pinGrid');
    const noResultsMsg = document.getElementById('noResultsMsg');
    const searchKeywordSpan = document.getElementById('searchKeyword');

    // User's Pixabay API Key
    const PIXABAY_API_KEY = '54737546-5efb8d109f26add2b1a56a2e0';

    // Hardcoded suggestions for "Google-like" feel
    const popularSearches = [
        "Nature photography", "Minimalist workspace", "Sports cars",
        "Cute cats", "Dark aesthetic", "Web design inspiration",
        "Coffee shop vibes", "Neon city lights", "Healthy recipes", "Home decor"
    ];

    if (searchForm && searchInput && pinGrid) {

        // 1. Handle Autocomplete Dropdown
        searchInput.addEventListener('input', function () {
            const query = this.value.trim();

            if (query.length === 0) {
                suggestionList.innerHTML = '';
                searchSuggestions.classList.add('d-none');
                return;
            }

            // Use Datamuse API for real, Google-like word autocompletion
            fetch(`https://api.datamuse.com/sug?s=${encodeURIComponent(query)}`)
                .then(res => res.json())
                .then(data => {
                    suggestionList.innerHTML = ''; // Clear previous
                    // Take top 5 realistic suggestions
                    const suggestions = data.slice(0, 5).map(item => item.word);

                    if (suggestions.length > 0) {
                        searchSuggestions.classList.remove('d-none');
                        suggestions.forEach(suggestion => {
                            const li = document.createElement('li');
                            li.className = 'list-group-item list-group-item-action border-0 px-3 py-2 fw-semibold';
                            li.style.cursor = 'pointer';
                            li.innerHTML = `<i class="bi bi-search me-2 text-muted"></i> ${suggestion}`;
                            li.addEventListener('click', function () {
                                searchInput.value = suggestion;
                                searchSuggestions.classList.add('d-none');
                                executeSearch(suggestion);
                            });
                            suggestionList.appendChild(li);
                        });
                    } else {
                        searchSuggestions.classList.add('d-none');
                    }
                })
                .catch(err => {
                    console.error("Autocomplete error:", err);
                    searchSuggestions.classList.add('d-none');
                });
        });

        // Hide suggestions when clicking outside
        document.addEventListener('click', function (e) {
            if (!searchForm.contains(e.target)) {
                searchSuggestions.classList.add('d-none');
            }
        });

        // 2. Handle Form Submit
        searchForm.addEventListener('submit', function (e) {
            e.preventDefault(); // Stop PHP reload
            searchSuggestions.classList.add('d-none'); // Hide autocomplete
            const query = searchInput.value.trim();
            if (query) {
                executeSearch(query);
            }
        });
    }

    // 3. Main Search Execution Function
    function executeSearch(query) {
        console.log("executeSearch called with query:", query);
        // Show loading state
        pinGrid.innerHTML = '<div class="text-center w-100 my-5"><div class="spinner-border text-danger" role="status"><span class="visually-hidden">Loading...</span></div></div>';
        noResultsMsg.classList.add('d-none');

        // Fetch both Photos and Videos simultaneously from Pixabay
        const imgUrl = `https://pixabay.com/api/?key=${PIXABAY_API_KEY}&q=${encodeURIComponent(query)}&image_type=photo&per_page=15&safesearch=true`;
        const vidUrl = `https://pixabay.com/api/videos/?key=${PIXABAY_API_KEY}&q=${encodeURIComponent(query)}&per_page=15&safesearch=true`;

        Promise.all([
            fetch(imgUrl).then(res => res.ok ? res.json() : { hits: [] }),
            fetch(vidUrl).then(res => res.ok ? res.json() : { hits: [] })
        ])
            .then(([imgData, vidData]) => {
                pinGrid.innerHTML = ''; // Clear loading

                // Tag results with their media type so we can handle them downstream safely
                const images = (imgData.hits || []).map(h => ({ ...h, mediaType: 'image' }));
                const videos = (vidData.hits || []).map(h => ({ ...h, mediaType: 'video' }));

                // Merge videos and pictures into one massive chaotic grid
                let combined = [...images, ...videos];

                // Shuffle them so the videos aren't all clustered at the end
                combined.sort(() => Math.random() - 0.5);

                if (combined.length > 0) {
                    console.log(`Found ${combined.length} mixed hits. Rendering...`);
                    combined.forEach(item => {
                        let mediaTag = '';
                        let imgSrc = '';
                        let imgTitle = item.tags || "Pixabay Media";

                        let durationBadge = '';

                        if (item.mediaType === 'video') {
                            // Use the smallest playable video for the grid preview to save bandwidth
                            imgSrc = item.videos?.tiny?.url || item.videos?.small?.url;
                            if (!imgSrc) return; // Skip if no valid video URL
                            mediaTag = `<video src="${imgSrc}" class="card-img-top pin-img w-100 h-100" style="object-fit: cover; pointer-events: none;" autoplay loop muted playsinline></video>`;

                            // Format duration (e.g., 14 => "0:14")
                            if (item.duration) {
                                const minutes = Math.floor(item.duration / 60);
                                const seconds = item.duration % 60;
                                const formattedTime = `${minutes}:${seconds.toString().padStart(2, '0')}`;
                                durationBadge = `<div class="position-absolute top-0 start-0 m-2 mt-3 ms-3 px-2 py-1 bg-light text-dark fw-bold rounded-pill shadow-sm" style="font-size: 0.75rem; z-index: 5; opacity: 0.9;">${formattedTime}</div>`;
                            }
                        } else {
                            imgSrc = item.largeImageURL; // high quality image
                            if (!imgSrc) return;
                            mediaTag = `<img src="${imgSrc}" class="card-img-top pin-img w-100 h-100" style="object-fit: cover;" alt="${imgTitle}" loading="lazy">`;
                        }

                        const downloadName = item.mediaType === 'video' ? 'pixabay_video.mp4' : 'pixabay_image.jpg';
                        const downloadText = item.mediaType === 'video' ? 'Download video' : 'Download image';

                        const pinHTML = `
                        <div class="pin-item card border-0 shadow-sm position-relative overflow-hidden" data-bs-toggle="modal" data-bs-target="#imageModal" data-img-src="${imgSrc}" data-title="${imgTitle}" data-file-type="${item.mediaType}" style="border-radius: 16px;">
                            ${mediaTag}
                            ${durationBadge}
                            <div class="pin-overlay d-flex flex-column justify-content-between p-3 position-absolute top-0 start-0 w-100 h-100" style="background: rgba(0,0,0,0.4); opacity: 0; transition: opacity 0.2s; pointer-events: none;">
                                <!-- Top Action -->
                                <div class="d-flex justify-content-end w-100">
                                    <button class="btn btn-danger rounded-pill fw-bold px-4 py-2 save-btn pointer-events-auto" style="z-index: 10; background-color: #e60023; border: none;">Save</button>
                                </div>
                                <!-- Bottom Actions -->
                                <div class="d-flex justify-content-between align-items-end w-100 mt-auto">
                                    <div class="text-white fw-bold text-truncate text-capitalize" style="max-width: 60%; font-size:0.85rem; text-shadow: 1px 1px 3px rgba(0,0,0,0.8);">
                                        ${imgTitle}
                                    </div>
                                    <div class="d-flex gap-2">
                                        <button class="btn btn-light rounded-circle shadow-sm pointer-events-auto d-flex align-items-center justify-content-center copy-link-btn" title="Share" style="width: 32px; height: 32px; z-index: 10;" data-link="${imgSrc}">
                                            <i class="bi bi-upload" style="font-size: 0.85rem;"></i>
                                        </button>
                                        <button class="btn btn-light rounded-circle shadow-sm pointer-events-auto d-flex align-items-center justify-content-center more-options-btn" title="More" style="width: 32px; height: 32px; z-index: 10;" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="bi bi-three-dots" style="font-size: 0.85rem;"></i>
                                        </button>
                                        <!-- Inline Feed Dropdown for Download -->
                                        <ul class="dropdown-menu shadow-sm border-0 rounded-4 p-2 pointer-events-auto z-3">
                                            <li><a class="dropdown-item fw-semibold rounded-3 py-2 js-download-btn" href="#" data-url="${imgSrc}" data-name="${downloadName}">${downloadText}</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                        pinGrid.insertAdjacentHTML('beforeend', pinHTML);
                    });

                    bindDynamicEvents();

                } else {
                    searchKeywordSpan.innerText = query;
                    noResultsMsg.classList.remove('d-none');
                }
            })
            .catch(err => {
                console.error("Pixabay dual fetch error:", err);
                pinGrid.innerHTML = `<div class="alert alert-danger w-100 text-center rounded-pill">Could not fetch media. Please check your internet connection.</div>`;
            });
    }

    // Helper to bind events to elements that are injected by JS after page load
    function bindDynamicEvents() {
        const saveBtns = document.querySelectorAll('.save-btn');
        saveBtns.forEach(function (btn) {
            // Remove old listener to avoid firing twice if we somehow bound it before
            const newBtn = btn.cloneNode(true);
            btn.parentNode.replaceChild(newBtn, btn);
            newBtn.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                if (newBtn.innerText.trim() === "Save") {
                    newBtn.innerText = "Saved";
                    newBtn.classList.remove('btn-danger');
                    newBtn.classList.add('btn-dark');
                    newBtn.style.backgroundColor = '#111';
                } else {
                    newBtn.innerText = "Save";
                    newBtn.classList.remove('btn-dark');
                    newBtn.classList.add('btn-danger');
                    newBtn.style.backgroundColor = '#e60023';
                }
            });
        });

        const copyBtns = document.querySelectorAll('.copy-link-btn');
        copyBtns.forEach(function (btn) {
            const newBtn = btn.cloneNode(true);
            btn.parentNode.replaceChild(newBtn, btn);
            newBtn.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                const linkToCopy = newBtn.getAttribute('data-link') || window.location.href;
                navigator.clipboard.writeText(linkToCopy).then(() => {
                    alert('Link copied to clipboard!');
                }).catch(err => {
                    console.error('Failed to copy text: ', err);
                });
            });
        });
    }

});
