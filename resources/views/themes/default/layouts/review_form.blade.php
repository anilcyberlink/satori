<div id="review-modal"
    class="fixed inset-0 z-[1000] hidden overflow-y-auto bg-[#061d30]/75 px-4 py-6 backdrop-blur-sm sm:px-6 sm:py-10"
    role="dialog" aria-modal="true" aria-labelledby="review-modal-title" aria-hidden="true">
    <div class="flex min-h-full w-full items-center justify-center">
        <div id="review-modal-panel" class="relative w-full max-w-3xl overflow-hidden rounded-[8px] bg-white shadow-2xl">
            <!-- MODAL HEADER -->
            <div class="relative overflow-hidden bg-[var(--primary-dark)] px-5 py-5 sm:px-7 sm:py-6">
                <div class="relative flex items-start justify-between gap-5">
                    <div>
                        <div class="mb-2 flex items-center gap-2">
                            <span
                                class="flex h-7 w-7 items-center justify-center rounded-full bg-white/10 text-[#69c4dc]">
                                <i class="fa-solid fa-comment-dots text-sm" aria-hidden="true">
                                </i>
                            </span>
                            <span class="text-base font-bold uppercase tracking-[0.16em] text-[#8dd8eb] sm:text-base">
                                SATORI ADVENTURES
                            </span>
                        </div>
                        <h2 id="review-modal-title"
                            class="text-[21px] font-black uppercase leading-tight tracking-tight text-white sm:text-[25px]">
                            SHARE YOUR EXPERIENCE
                        </h2>
                    </div>
                    <!-- CLOSE -->
                    <button type="button" id="close-review-modal"
                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white/10 text-white transition-transform duration-300 hover:rotate-90 hover:bg-white/20 focus:outline-none focus:ring-2 focus:ring-white/30"
                        aria-label="Close review form">
                        <i class="fa-solid fa-xmark text-[13px]" aria-hidden="true">
                        </i>
                    </button>
                </div>
            </div>

            <form id="traveller-review-form" action="{{ route('review.post') }}" method="POST"
                enctype="multipart/form-data" class="max-h-[calc(100vh-190px)] overflow-y-auto">
                @csrf
                <input type="hidden" name="trip_uri" value="{{ $data->uri }}">
                <!--  PERSONAL INFORMATION -->
                <div class="border-b border-slate-200 px-5 py-5 sm:px-7 sm:py-6">
                    <div class="mb-4">
                        <h3
                            class="text-[13px] font-black uppercase tracking-wide text-[var(--figma-navy)] sm:text-[14px]">
                            PERSONAL INFORMATION
                        </h3>
                        <p class="mt-1 text-base text-slate-500 sm:text-base">
                            Tell us a little about yourself.
                        </p>
                    </div>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <!-- FULL NAME -->
                        <div>
                            <label for="review-name"
                                class="mb-1.5 block text-base font-bold uppercase tracking-wide text-[var(--figma-navy)]">
                                Full Name
                                <span class="text-red-500">
                                    *
                                </span>
                            </label>
                            <input id="review-name" name="name" type="text" required maxlength="100"
                                autocomplete="name" placeholder="Enter your full name"
                                class="h-10 w-full rounded-[4px] border border-slate-200 bg-slate-50 px-3 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-[var(--teal-brand)] focus:bg-white focus:ring-2 focus:ring-[var(--teal-brand)]/10">
                        </div>
                        <!-- EMAIL -->
                        <div>
                            <label for="review-email"
                                class="mb-1.5 block text-base font-bold uppercase tracking-wide text-[var(--figma-navy)]">
                                Email Address
                                <span class="text-red-500">
                                    *
                                </span>
                            </label>
                            <input id="review-email" name="email" type="email" required maxlength="150"
                                autocomplete="email" placeholder="you@example.com"
                                class="h-10 w-full rounded-[4px] border border-slate-200 bg-slate-50 px-3 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-[var(--teal-brand)] focus:bg-white focus:ring-2 focus:ring-[var(--teal-brand)]/10">
                        </div>
                        <!-- COUNTRY -->
                        <div>
                            <label for="review-country"
                                class="mb-1.5 block text-base font-bold uppercase tracking-wide text-[var(--figma-navy)]">
                                Country / Nationality
                            </label>
                            <select id="review-country" name="country" type="text" maxlength="80"
                                autocomplete="country-name" placeholder="e.g. United Kingdom"
                                class="h-10 w-full rounded-[4px] border border-slate-200 bg-slate-50 px-3 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-[var(--teal-brand)] focus:bg-white focus:ring-2 focus:ring-[var(--teal-brand)]/10">
                                @include('themes.default.common.country')
                            </select>
                            {{-- <input id="review-country" name="country" type="text" maxlength="80"
                                        autocomplete="country-name" placeholder="e.g. United Kingdom"
                                        class="h-10 w-full rounded-[4px] border border-slate-200 bg-slate-50 px-3 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-[var(--teal-brand)] focus:bg-white focus:ring-2 focus:ring-[var(--teal-brand)]/10"> --}}
                        </div>
                        <!-- TRAVEL DATE -->
                        <div>
                            <label for="review-travel-date"
                                class="mb-1.5 block text-base font-bold uppercase tracking-wide text-[var(--figma-navy)]">
                                Travel Date
                            </label>
                            <input id="review-travel-date" name="travel_date" type="date" max="{{ date('Y-m-d') }}"
                                class="h-10 w-full rounded-[4px] border border-slate-200 bg-slate-50 px-3 text-sm text-slate-700 outline-none transition focus:border-[var(--teal-brand)] focus:bg-white focus:ring-2 focus:ring-[var(--teal-brand)]/10">
                        </div>
                    </div>
                </div>
                <!-- TRIP INFORMATION  -->
                <div class="border-b border-slate-200 px-5 py-5 sm:px-7 sm:py-6">
                    <div class="mb-4">
                        <h3
                            class="text-[13px] font-black uppercase tracking-wide text-[var(--figma-navy)] sm:text-[14px]">
                            TRIP INFORMATION
                        </h3>
                        <p class="mt-1 text-base text-slate-500 sm:text-base">
                            Help us connect your story with the right adventure.
                        </p>
                    </div>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <!-- TREK -->
                        <div>
                            <label for="review-trip"
                                class="mb-1.5 block text-base font-bold uppercase tracking-wide text-[var(--figma-navy)]">
                                Trek / Expedition
                                <span class="text-red-500">
                                    *
                                </span>
                            </label>
                            <input id="review-trip" name="trip_name" type="text" required maxlength="150"
                                value="{{ $data->trip_title }}" readonly
                                class="h-10 w-full rounded-[4px] border border-slate-200 bg-slate-50 px-3 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-[var(--teal-brand)] focus:bg-white focus:ring-2 focus:ring-[var(--teal-brand)]/10">
                        </div>
                        <!-- TRAVEL TYPE -->
                        <div>
                            <label for="review-travel-type"
                                class="mb-1.5 block text-base font-bold uppercase tracking-wide text-[var(--figma-navy)]">
                                Travel Type
                            </label>
                            <div class="relative">
                                <select id="review-travel-type" name="travel_type"
                                    class="h-10 w-full appearance-none rounded-[4px] border border-slate-200 bg-slate-50 px-3 pr-9 text-sm text-slate-700 outline-none transition focus:border-[var(--teal-brand)] focus:bg-white focus:ring-2 focus:ring-[var(--teal-brand)]/10">
                                    <option value="" selected disabled hidden>Select travel type</option>
                                    <option value="trekking">Trekking</option>
                                    <option value="expedition">Peak / Mountain Expedition</option>
                                    <option value="climbing">Peak Climbing</option>
                                    <option value="tour">Cultural / Adventure Tour</option>
                                    <option value="expedition-tour">Expedition & Tour</option>
                                </select>
                                <i class="fa-solid fa-chevron-down pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-base text-slate-500"
                                    aria-hidden="true">
                                </i>
                            </div>
                        </div>
                        <!-- EXPERIENCE TITLE -->
                        <div class="sm:col-span-2">
                            <label for="review-title"
                                class="mb-1.5 block text-base font-bold uppercase tracking-wide text-[var(--figma-navy)]">
                                Experience Title
                                <span class="text-red-500">
                                    *
                                </span>
                            </label>
                            <input id="review-title" name="review_title" type="text" required maxlength="150"
                                placeholder="Give your experience a short title"
                                class="h-10 w-full rounded-[4px] border border-slate-200 bg-slate-50 px-3 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-[var(--teal-brand)] focus:bg-white focus:ring-2 focus:ring-[var(--teal-brand)]/10">
                        </div>
                    </div>
                </div>
                <!--  RATING -->
                <div class="border-b border-slate-200 px-5 py-5 sm:px-7 sm:py-6">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h3
                                class="text-[13px] font-black uppercase tracking-wide text-[var(--figma-navy)] sm:text-[14px]">
                                YOUR RATING
                                <span class="text-red-500">
                                    *
                                </span>
                            </h3>
                            <p class="mt-1 text-base text-slate-500 sm:text-base">
                                How would you rate your overall experience?
                            </p>
                        </div>
                        <div class="flex items-center gap-1" id="review-rating">
                            <input type="hidden" name="rating" id="review-rating-value" value="0">
                            <button type="button"
                                class="review-star flex h-8 w-8 items-center justify-center text-slate-300 transition hover:scale-110"
                                data-rating="1" aria-label="1 star">
                                <i class="fa-solid fa-star text-base">
                                </i>
                            </button>
                            <button type="button"
                                class="review-star flex h-8 w-8 items-center justify-center text-slate-300 transition hover:scale-110"
                                data-rating="2" aria-label="2 stars">
                                <i class="fa-solid fa-star text-base">
                                </i>
                            </button>
                            <button type="button"
                                class="review-star flex h-8 w-8 items-center justify-center text-slate-300 transition hover:scale-110"
                                data-rating="3" aria-label="3 stars">
                                <i class="fa-solid fa-star text-base">
                                </i>
                            </button>
                            <button type="button"
                                class="review-star flex h-8 w-8 items-center justify-center text-slate-300 transition hover:scale-110"
                                data-rating="4" aria-label="4 stars">
                                <i class="fa-solid fa-star text-base">
                                </i>
                            </button>
                            <button type="button"
                                class="review-star flex h-8 w-8 items-center justify-center text-slate-300 transition hover:scale-110"
                                data-rating="5" aria-label="5 stars">
                                <i class="fa-solid fa-star text-base">
                                </i>
                            </button>
                        </div>
                    </div>
                </div>
                <!-- EXPERIENCE -->
                <div class="border-b border-slate-200 px-5 py-5 sm:px-7 sm:py-6">
                    <div class="mb-4">
                        <h3
                            class="text-[13px] font-black uppercase tracking-wide text-[var(--figma-navy)] sm:text-[14px]">
                            YOUR EXPERIENCE
                        </h3>
                    </div>
                    <!-- REVIEW -->
                    <div>
                        <label for="review-message"
                            class="mb-1.5 block text-base font-bold uppercase tracking-wide text-[var(--figma-navy)]">
                            Your Review
                            <span class="text-red-500">
                                *
                            </span>
                        </label>
                        <textarea id="review-message" name="message" rows="5" required maxlength="3000"
                            placeholder="Tell us about your journey, the guides, service, highlights and what made your experience memorable..."
                            class="w-full resize-y rounded-[4px] border border-slate-200 bg-slate-50 px-3 py-3 text-sm leading-[1.7] text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-[var(--teal-brand)] focus:bg-white focus:ring-2 focus:ring-[var(--teal-brand)]/10"></textarea>
                        <div class="mt-1 flex justify-end">
                            <span id="review-character-count" class="text-base text-slate-400">
                                0 / 3000
                            </span>
                        </div>
                    </div>
                    <!-- HIGHLIGHT -->
                    <div class="mt-4">
                        <label for="review-highlight"
                            class="mb-1.5 block text-base font-bold uppercase tracking-wide text-[var(--figma-navy)]">
                            What Did You Like Most?
                        </label>
                        <input id="review-highlight" name="highlight" type="text" maxlength="250"
                            placeholder="e.g. Our guide, organization, scenery, hospitality..."
                            class="h-10 w-full rounded-[4px] border border-slate-200 bg-slate-50 px-3 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-[var(--teal-brand)] focus:bg-white focus:ring-2 focus:ring-[var(--teal-brand)]/10">
                    </div>
                </div>
                <!--  SERVICE EXPERIENCE -->
                <div class="border-b border-slate-200 px-5 py-5 sm:px-7 sm:py-6">
                    <div class="mb-4">
                        <h3
                            class="text-[13px] font-black uppercase tracking-wide text-[var(--figma-navy)] sm:text-[14px]">
                            SERVICE EXPERIENCE
                        </h3>
                        <p class="mt-1 text-base text-slate-500 sm:text-base">
                            Optional ratings that help us improve and understand your experience.
                        </p>
                    </div>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                        <!-- GUIDE -->
                        <div>
                            <label for="review-guide-rating"
                                class="mb-1.5 block text-base font-bold uppercase tracking-wide text-[var(--figma-navy)]">
                                Guide & Staff
                            </label>
                            <select id="review-guide-rating" name="guide_rating"
                                class="h-10 w-full rounded-[4px] border border-slate-200 bg-slate-50 px-3 text-base text-slate-700 outline-none transition focus:border-[var(--teal-brand)] focus:bg-white focus:ring-2 focus:ring-[var(--teal-brand)]/10">
                                <option value="">Not rated</option>
                                <option value="5">Excellent</option>
                                <option value="4">Very Good</option>
                                <option value="3">Good</option>
                                <option value="2">Fair</option>
                                <option value="1">Poor</option>
                            </select>
                        </div>
                        <!-- ACCOMMODATION -->
                        <div>
                            <label for="review-accommodation-rating"
                                class="mb-1.5 block text-base font-bold uppercase tracking-wide text-[var(--figma-navy)]">
                                Accommodation
                            </label>
                            <select id="review-accommodation-rating" name="accommodation_rating"
                                class="h-10 w-full rounded-[4px] border border-slate-200 bg-slate-50 px-3 text-base text-slate-700 outline-none transition focus:border-[var(--teal-brand)] focus:bg-white focus:ring-2 focus:ring-[var(--teal-brand)]/10">
                                <option value="">Not rated</option>
                                <option value="5">Excellent</option>
                                <option value="4">Very Good</option>
                                <option value="3">Good</option>
                                <option value="2">Fair</option>
                                <option value="1">Poor</option>
                            </select>
                        </div>
                        <!-- SAFETY -->
                        <div>
                            <label for="review-safety-rating"
                                class="mb-1.5 block text-base font-bold uppercase tracking-wide text-[var(--figma-navy)]">
                                Safety & Organization
                            </label>
                            <select id="review-safety-rating" name="safety_rating"
                                class="h-10 w-full rounded-[4px] border border-slate-200 bg-slate-50 px-3 text-base text-slate-700 outline-none transition focus:border-[var(--teal-brand)] focus:bg-white focus:ring-2 focus:ring-[var(--teal-brand)]/10">
                                <option value="">Not rated</option>
                                <option value="5">Excellent</option>
                                <option value="4">Very Good</option>
                                <option value="3">Good</option>
                                <option value="2">Fair</option>
                                <option value="1">Poor</option>
                            </select>
                        </div>
                    </div>
                </div>
                <!-- RECOMMENDATION -->
                <div class="border-b border-slate-200 px-5 py-5 sm:px-7 sm:py-6">
                    <h3 class="text-[13px] font-black uppercase tracking-wide text-[var(--figma-navy)] sm:text-[14px]">
                        WOULD YOU RECOMMEND US?
                        <span class="text-red-500">
                            *
                        </span>
                    </h3>
                    <div class="mt-3 flex flex-wrap gap-2">
                        <label class="relative cursor-pointer">
                            <input type="radio" name="recommend" value="yes" class="peer sr-only">
                            <span
                                class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-slate-50 px-4 py-2 text-base font-bold uppercase text-slate-600 transition peer-checked:border-[var(--figma-blue)] peer-checked:bg-[var(--figma-blue)] peer-checked:text-white">
                                <i class="fa-solid fa-thumbs-up text-base" aria-hidden="true">
                                </i>
                                YES, DEFINITELY
                            </span>
                        </label>
                        <label class="relative cursor-pointer">
                            <input type="radio" name="recommend" value="maybe" class="peer sr-only">
                            <span
                                class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-slate-50 px-4 py-2 text-base font-bold uppercase text-slate-600 transition peer-checked:border-[var(--figma-blue)] peer-checked:bg-[var(--figma-blue)] peer-checked:text-white">
                                MAYBE
                            </span>
                        </label>
                        <label class="relative cursor-pointer">
                            <input type="radio" name="recommend" value="no" class="peer sr-only">
                            <span
                                class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-slate-50 px-4 py-2 text-base font-bold uppercase text-slate-600 transition peer-checked:border-[var(--figma-blue)] peer-checked:bg-[var(--figma-blue)] peer-checked:text-white">
                                NO
                            </span>
                        </label>
                    </div>
                </div>
                <!-- PROFILE & PHOTOS -->
                <div class="border-b border-slate-200 px-5 py-5 sm:px-7 sm:py-6">
                    <div class="mb-4">
                        <h3
                            class="text-[13px] font-black uppercase tracking-wide text-[var(--figma-navy)] sm:text-[14px]">
                            PROFILE & PHOTOS
                        </h3>
                        <p class="mt-1 text-base text-slate-500 sm:text-base">
                            Add a photo to make your testimonial more personal.
                        </p>
                    </div>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <!-- PROFILE PHOTO -->
                        <div>
                            <label for="review-profile-photo"
                                class="mb-1.5 block text-base font-bold uppercase tracking-wide text-[var(--figma-navy)]">
                                Profile Photo
                            </label>
                            <input id="review-profile-photo" name="profile_photo" type="file"
                                accept="image/jpeg,image/png,image/webp"
                                class="block w-full rounded-[4px] border border-slate-200 bg-slate-50 text-base text-slate-600 file:mr-3 file:border-0 file:bg-[#d7ebf3] file:px-3 file:py-2.5 file:text-base file:font-bold file:uppercase file:text-[var(--figma-navy)]">
                            <p class="mt-1 text-base text-slate-400">
                                JPG, PNG or WEBP · Recommended: square image
                            </p>
                        </div>

                        <!-- TRAVEL PHOTOS -->
                        <div>
                            <label for="review-photos-picker"
                                class="mb-1.5 block text-base font-bold uppercase tracking-wide text-[var(--figma-navy)]">
                                Travel Photos
                            </label>

                            <!-- Single Image Picker -->
                            <input id="review-photos-picker" type="file"
                                accept="image/jpeg,image/png,image/webp"
                                class="block w-full rounded-[4px] border border-slate-200 bg-slate-50 text-base text-slate-600 file:mr-3 file:border-0 file:bg-[#d7ebf3] file:px-3 file:py-2.5 file:text-base file:font-bold file:uppercase file:text-[var(--figma-navy)]">

                            <!-- Actual Input Submitted With Form -->
                            <input id="review-photos" type="file" name="photos[]" multiple hidden>

                            <div class="mt-2 flex items-center justify-between">
                                <p class="text-base text-slate-400">
                                    Upload up to 6 trekking or expedition photos.
                                </p>
                                <span id="review-photo-count" class="text-base font-bold text-slate-500">
                                    0 / 6
                                </span>
                            </div>

                            <p id="review-photo-error" class="mt-1 hidden text-sm text-red-500"></p>

                            <!-- Selected Images -->
                            <div id="review-photo-list" class="mt-3 space-y-2"></div>

                        </div>

                        <!-- SOCIAL -->
                        <div class="sm:col-span-2">
                            <label for="review-social"
                                class="mb-1.5 block text-base font-bold uppercase tracking-wide text-[var(--figma-navy)]">
                                Social / Profile URL
                            </label>
                            <input id="review-social" name="social_url" type="url" maxlength="300"
                                placeholder="https://instagram.com/yourprofile"
                                class="h-10 w-full rounded-[4px] border border-slate-200 bg-slate-50 px-3 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-[var(--teal-brand)] focus:bg-white focus:ring-2 focus:ring-[var(--teal-brand)]/10">
                        </div>
                    </div>
                </div>
                <!-- CONSENT -->
                <div class="bg-[#f5f9fb] px-5 py-5 sm:px-7 sm:py-6">
                    <label class="flex cursor-pointer items-start gap-3">
                        <input type="checkbox" name="publish_consent" value="1" required
                            class="mt-0.5 h-4 w-4 shrink-0 accent-[var(--figma-blue)]">
                        <span class="text-base leading-[1.65] text-slate-600 sm:text-base">
                            I give Satori Adventures permission to publish my review, name, country and submitted
                            photographs on its website and promotional channels.
                            <span class="font-bold text-red-500">
                                *
                            </span>
                        </span>
                    </label>
                    <label class="mt-3 flex cursor-pointer items-start gap-3">
                        <input type="checkbox" name="contact_consent" value="1"
                            class="mt-0.5 h-4 w-4 shrink-0 accent-[var(--figma-blue)]">
                        <span class="text-base leading-[1.65] text-slate-600 sm:text-base">
                            Satori Adventures may contact me regarding my submitted review if clarification is
                            required.
                        </span>
                    </label>
                    <!-- FORM ACTIONS -->
                    <div class="mt-5 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                        <button type="button" id="cancel-review-modal"
                            class="inline-flex h-10 items-center justify-center rounded-[4px] border border-slate-300 bg-white px-6 text-base font-bold uppercase tracking-wide text-slate-600 transition hover:bg-slate-50">
                            CANCEL
                        </button>
                        <button type="submit"
                            class="inline-flex h-10 items-center justify-center gap-2 rounded-[4px] bg-[#06243a] px-7 text-base font-bold uppercase tracking-wide text-white shadow-sm transition hover:bg-[var(--figma-blue)] hover:shadow-md">
                            SUBMIT REVIEW
                            <i class="fa-solid fa-paper-plane text-base" aria-hidden="true">
                            </i>
                        </button>
                    </div>
                    <p class="mt-3 text-center text-base text-slate-400">
                        Your review may be reviewed by our team before publication.
                    </p>
                </div>
            </form>

        </div>
    </div>
</div>
<script>
    /* TRAVEL PHOTOS MULTIPLE UPLOAD */
    const reviewPhotoPicker = document.querySelector("#review-photos-picker");
    const reviewPhotosInput = document.querySelector("#review-photos");
    const reviewPhotoList = document.querySelector("#review-photo-list");
    const reviewPhotoCount = document.querySelector("#review-photo-count");
    const reviewPhotoError = document.querySelector("#review-photo-error");
    const reviewForm = document.querySelector("#traveller-review-form");

    const MAX_REVIEW_PHOTOS = 6;
    let selectedReviewPhotos = [];

    function showReviewPhotoError(message = "") {
        reviewPhotoError.textContent = message;
        reviewPhotoError.classList.toggle("hidden", !message);
    }

    async function getReviewPhotoHash(file) {
        const buffer = await file.arrayBuffer();
        const hash = await crypto.subtle.digest("SHA-256", buffer);

        return Array.from(new Uint8Array(hash))
            .map(byte => byte.toString(16).padStart(2, "0"))
            .join("");
    }

    function renderReviewPhotos() {
        reviewPhotoList.innerHTML = "";

        selectedReviewPhotos.forEach((photo, index) => {
            const item = document.createElement("div");

            item.className = "flex items-center justify-between gap-3 rounded-[4px] border border-slate-200 bg-slate-50 px-3 py-2";

            const fileName = document.createElement("span");
            fileName.className = "min-w-0 truncate text-sm font-medium text-slate-700";
            fileName.textContent = photo.file.name;

            const removeButton = document.createElement("button");
            removeButton.type = "button";
            removeButton.className = "flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-lg font-bold text-red-500 transition hover:bg-red-50 hover:text-red-700";
            removeButton.textContent = "×";
            removeButton.setAttribute("aria-label", `Remove ${photo.file.name}`);

            removeButton.addEventListener("click", () => {
                selectedReviewPhotos.splice(index, 1);
                updateReviewPhotoInput();
                renderReviewPhotos();
                showReviewPhotoError();
            });

            item.append(fileName, removeButton);
            reviewPhotoList.appendChild(item);
        });

        reviewPhotoCount.textContent = `${selectedReviewPhotos.length} / ${MAX_REVIEW_PHOTOS}`;
    }

    function updateReviewPhotoInput() {
        const dataTransfer = new DataTransfer();

        selectedReviewPhotos.forEach(photo => {
            dataTransfer.items.add(photo.file);
        });

        reviewPhotosInput.files = dataTransfer.files;
    }

    reviewPhotoPicker.addEventListener("change", async function () {
        const file = this.files[0];

        if (!file) return;

        // Allow selecting the same file again after removing it
        this.value = "";

        const allowedTypes = ["image/jpeg", "image/png", "image/webp"];

        if (!allowedTypes.includes(file.type)) {
            showReviewPhotoError("Only JPG, PNG and WEBP images are allowed.");
            return;
        }

        if (selectedReviewPhotos.length >= MAX_REVIEW_PHOTOS) {
            showReviewPhotoError("You can upload a maximum of 6 travel photos.");
            return;
        }

        showReviewPhotoError();

        try {
            const hash = await getReviewPhotoHash(file);

            // Prevent duplicate images based on actual file content
            const duplicate = selectedReviewPhotos.some(photo => photo.hash === hash);

            if (duplicate) {
                showReviewPhotoError("This image has already been selected.");
                return;
            }

            if (selectedReviewPhotos.length >= MAX_REVIEW_PHOTOS) {
                showReviewPhotoError("You can upload a maximum of 6 travel photos.");
                return;
            }

            selectedReviewPhotos.push({
                file: file,
                hash: hash
            });

            updateReviewPhotoInput();
            renderReviewPhotos();

        } catch (error) {
            showReviewPhotoError("Unable to process this image. Please try again.");
        }
    });

    // Reset selected photos when the review form is reset
    reviewForm.addEventListener("reset", function () {
        selectedReviewPhotos = [];
        reviewPhotosInput.value = "";
        reviewPhotoPicker.value = "";
        renderReviewPhotos();
        showReviewPhotoError();
    });

</script>