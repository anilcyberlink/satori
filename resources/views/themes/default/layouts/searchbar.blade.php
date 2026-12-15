<div id="search-modal"
    class="hidden fixed inset-0 z-[10001] flex items-center justify-center p-4 sm:p-6 bg-slate-950/70 backdrop-blur-sm">
    <button id="search-close" type="button"
        class="absolute top-5 right-5 sm:top-8 sm:right-8 flex items-center justify-center w-11 h-11 rounded-full bg-white/10 border border-white/20 text-white hover:bg-white hover:text-[var(--primary)] transition-all duration-300 hover:rotate-90 z-10"
        aria-label="Close search">
        <i class="fa-solid fa-xmark text-xl"></i>
    </button>

    <div
        class="satori-search-box w-full max-w-3xl rounded-3xl bg-[#0c3048] p-6 sm:p-10 shadow-2xl border border-white/10">
        <form method="GET" class="satori-search-form w-full" id="trip-search-form">
            <input type="text" id="search-input" name="q" class="satori-search-input w-full"
                aria-label="Search Satori Adventures" placeholder="Where do you want to go?" autocomplete="off">
            <button type="submit" class="satori-search-submit whitespace-nowrap">SEARCH</button>
        </form>

        <div id="search-suggestions" class="hidden mt-3 space-y-2 max-h-[280px] overflow-y-auto overflow-x-hidden overscroll-contain satori-suggestions"></div>

        <div class="satori-popular-search mt-7">
            <div class="flex items-center justify-between mb-4">
                <p class="text-white/70 text-xs font-bold tracking-[0.15em]">EXPLORE POPULAR DESTINATIONS</p>
                <span class="text-white/40 text-xs">TOP PICKS</span>
            </div>

            <div class="flex flex-wrap gap-2">
                <button type="button" data-search-term="Everest" class="satori-search-tag">EVEREST</button>
                <button type="button" data-search-term="Manaslu" class="satori-search-tag">MANASLU</button>
                <button type="button" data-search-term="Annapurna" class="satori-search-tag">ANNAPURNA</button>
                <button type="button" data-search-term="Langtang" class="satori-search-tag">LANGTANG</button>
            </div>
        </div>
    </div>
</div>
<style>
    /* SEARCH SUGGESTIONS */
    .satori-suggestions {
        width: 100%;
        box-sizing: border-box;
        scrollbar-width: thin;
        scrollbar-color: rgba(255, 255, 255, 0.2) transparent;
        overflow-x: hidden;
    }

    .satori-suggestion-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        width: 100%;
        min-width: 0;
        box-sizing: border-box;
        padding: 11px 15px;
        color: rgba(255, 255, 255, 0.85);
        background: rgba(255, 255, 255, 0.045);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 9px;
        font-size: 12px;
        font-weight: 500;
        transition: background 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease, color 0.25s ease;
    }

    .satori-suggestion-item>span:first-child {
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .satori-suggestion-item:hover {
        background: rgba(255, 255, 255, 0.13);
        border-color: rgba(255, 255, 255, 0.25);
        color: #fff;
        box-shadow: inset 3px 0 0 rgba(255, 255, 255, 0.5);
    }

    .satori-suggestion-item .suggestion-arrow {
        width: 27px;
        height: 27px;
        min-width: 27px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.08);
        color: rgba(255, 255, 255, 0.8);
        transition: all 0.25s ease;
    }

    .satori-suggestion-item:hover .suggestion-arrow {
        background: #fff;
        color: #0c3048;
    }

    .satori-search-message {
        padding: 13px 15px;
        border-radius: 9px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.08);
        color: rgba(255, 255, 255, 0.7);
        font-size: 12px;
    }
    
    .satori-suggestions {
        overscroll-behavior-y: contain;
        -webkit-overflow-scrolling: touch;
    }

    /* PREVENT BACKGROUND SCROLL */
    html.search-modal-open,
    body.search-modal-open {
        overflow: hidden !important;
        overscroll-behavior: none;
    }

    .satori-search-tag {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 9px 20px;
        border-radius: 50px;
        background: rgba(255, 255, 255, 0.10);
        border: 1px solid rgba(255, 255, 255, 0.15);
        color: #fff;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.06em;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .satori-search-tag:hover {
        background: #fff;
        color: var(--primary);
        border-color: #fff;
        transform: translateY(-2px);
    }
</style>
<script>
    /* TRIP SEARCH AUTOCOMPLETE */
    const searchInput = document.getElementById("search-input");
    const searchForm = document.getElementById("trip-search-form");
    const searchSuggestions = document.getElementById("search-suggestions");

    let searchTimeout = null;
    let searchController = null;

    if (searchInput && searchSuggestions) {
        searchInput.addEventListener("input", function() {
            const keyword = this.value.trim();

            clearTimeout(searchTimeout);

            if (searchController) {
                searchController.abort();
            }

            if (keyword.length < 3) {
                searchSuggestions.innerHTML = "";
                searchSuggestions.classList.add("hidden");
                return;
            }

            searchSuggestions.innerHTML =
                `<div class="satori-search-message"><i class="fa-solid fa-spinner fa-spin mr-2"></i> Searching trips...</div>`;

            searchSuggestions.classList.remove("hidden");

            searchTimeout = setTimeout(async () => {
                searchController = new AbortController();

                try {
                    const response = await fetch(
                        `{{ route('trip.search') }}?q=${encodeURIComponent(keyword)}`, {
                            headers: {
                                "Accept": "application/json"
                            },
                            signal: searchController.signal
                        });

                    if (!response.ok) throw new Error("Search failed");

                    const trips = await response.json();

                    if (searchInput.value.trim() !== keyword) return;

                    if (!trips.length) {
                        searchSuggestions.innerHTML =
                            `<div class="satori-search-message">No trips found matching "${escapeSearchText(keyword)}". Try another destination.</div>`;

                        return;
                    }

                    searchSuggestions.innerHTML = trips.map(trip => `
                        <a href="${trip.url}" class="satori-suggestion-item">
                            <span>${escapeSearchText(trip.title)}</span>
                            <span class="suggestion-arrow">
                                <i class="fa-solid fa-arrow-right text-xs"></i>
                            </span>
                        </a>
                    `).join("");

                } catch (error) {
                    if (error.name !== "AbortError") {
                        console.error(error);

                        searchSuggestions.innerHTML =
                            `<div class="satori-search-message text-red-300">Unable to search trips. Please try again.</div>`;
                    }
                }
            }, 300);
        });
    }

    function escapeSearchText(value) {
        const div = document.createElement("div");
        div.textContent = value;
        return div.innerHTML;
    }

    /* POPULAR SEARCH */
    document.querySelectorAll("[data-search-term]").forEach((button) => {
        button.addEventListener("click", () => {
            const keyword = button.dataset.searchTerm;

            searchInput.value = keyword;
            searchInput.dispatchEvent(new Event("input", {
                bubbles: true
            }));
            searchInput.focus();
        });
    });
</script>
