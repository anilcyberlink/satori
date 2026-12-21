@extends('admin.master')
@section('title', 'Trip Review Details')
@section('breadcrumb')
    <a href="{{ route('trip-review') }}" class="btn btn-default btn-sm"><i class="fa fa-arrow-left"></i> Back to Reviews</a>
@endsection
@section('content')

    <div class="review-page">
        <div class="review-actions">
            <a href="{{ url('admin-trip-edit-review/' . $data->id . '/edit') }}" class="btn btn-primary btn-sm"><i class="fa fa-pencil"></i> Edit Review</a>
        </div>

        <div class="review-header">
            <div class="review-user">
                @if ($data->image_url)
                    <img src="{{ $data->image_url }}" class="review-avatar" alt="{{ $data->full_name }}"
                        onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                    <div class="review-avatar-placeholder" style="display:none;">
                        {{ strtoupper(substr($data->full_name ?: 'G', 0, 1)) }}
                    </div>
                @else
                    <div class="review-avatar-placeholder">
                        {{ strtoupper(substr($data->full_name ?: 'G', 0, 1)) }}
                    </div>
                @endif

                <div>
                    <h3>{{ $data->full_name ?: 'Guest Reviewer' }}</h3>
                    <p><i class="fa fa-map-marker"></i> {{ $data->country ?: 'Country not specified' }}</p>

                    <p style="margin-top:4px;">
                        Review
                        @if ($data->review_type === 'Google')
                            <strong>Google</strong>
                        @else
                            <strong>TripAdvisor</strong>
                        @endif
                        &nbsp;|&nbsp;
                        Submitted {{ $data->created_at ? $data->created_at->format('d M Y') : '-' }}
                    </p>
                </div>
            </div>

            <div class="review-header-right">
                <div class="review-rating">
                    {{ $data->rating ?: 0 }}/5 <small>Overall rating</small>
                </div>

                <div class="stars">
                    {{ str_repeat('★', max(0, min(5, (int) $data->rating))) }}{{ str_repeat('☆', 5 - max(0, min(5, (int) $data->rating))) }}
                </div>

                @if ($data->status == 1)
                    <span class="review-status active">Published</span>
                @else
                    <span class="review-status inactive">Pending / Inactive</span>
                @endif
            </div>
        </div>

        <div class="review-section">
            <h4 class="section-heading"><i class="fa fa-comment-o"></i> Review Details</h4>
            <div class="section-content">
                <h3 class="review-title">{{ $data->title ?: 'Travel Review' }}</h3>
                <p class="review-message">{{ $data->message ?: 'No review message provided.' }}</p>
                @if ($data->highlight)
                    <div class="highlight-box">
                        <strong><i class="fa fa-star"></i> Trip Highlight</strong>
                        <p>{{ $data->highlight }}</p>
                    </div>
                @endif
            </div>
        </div>

        <div class="review-section">
            <h4 class="section-heading"><i class="fa fa-suitcase"></i> Travel Information</h4>
            <div class="section-content">
                <div class="detail-grid">
                    <div class="detail-item"><label>Trip / Destination</label><div class="value">{{ $data->trip_title ?: '-' }}</div></div>
                    <div class="detail-item"><label>Travel Date</label><div class="value">{{ $data->travel_date ? \Carbon\Carbon::parse($data->travel_date)->format('d F Y') : '-' }}</div></div>
                    <div class="detail-item"><label>Travel Type</label><div class="value">{{ $data->travel_type ?: '-' }}</div></div>
                    <div class="detail-item"><label>Recommendation</label><div class="value">{{ $data->recommend ?: '-' }}</div></div>
                </div>
            </div>
        </div>

        <div class="review-section">
            <h4 class="section-heading"><i class="fa fa-star-o"></i> Experience Ratings</h4>
            <div class="section-content">
                <div class="rating-list">
                    @foreach (['Tour Guide' => $data->guide_rating,'Accommodation' => $data->accommodation_rating,'Safety' => $data->safety_rating] as $label => $rating)
                        <div class="rating-item">
                            <label>{{ $label }}</label>
                            <strong>{{ $rating !== null ? $rating . '/5' : 'Not rated' }}</strong>
                            @if ($rating !== null)
                                <div class="stars">{{ str_repeat('★',max(0,min(5,(int) $rating))) }}{{ str_repeat('☆',5-max(0,min(5,(int) $rating))) }}</div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="review-section">
            <h4 class="section-heading"><i class="fa fa-user"></i> Contact Information</h4>
            <div class="section-content">
                <div class="detail-grid">
                    <div class="detail-item"><label>Full Name</label><div class="value">{{ $data->full_name ?: '-' }}</div></div>
                    <div class="detail-item"><label>Country</label><div class="value">{{ $data->country ?: '-' }}</div></div>
                    <div class="detail-item"><label>Email Address</label><div class="value">{{ $data->email ?: '-' }}</div></div>
                    <div class="detail-item"><label>Contact Number</label><div class="value">{{ $data->contact ?: '-' }}</div></div>
                    <div class="detail-item"><label>Social Profile</label><div class="value">@if($data->social_url)<a href="{{ $data->social_url }}" target="_blank" rel="noopener noreferrer">View Profile <i class="fa fa-external-link"></i></a>@else - @endif</div></div>
                </div>
            </div>
        </div>

        <div class="review-section">
            <h4 class="section-heading"><i class="fa fa-picture-o"></i> Trip Photo Gallery <span class="section-count">{{ $data->images->count() }} Photos</span></h4>
            <div class="section-content">
                @forelse ($data->images as $img)
                    <div class="gallery-grid" style="display:inline-grid;vertical-align:top;width:150px;margin:0 10px 10px 0;">
                        <a href="{{ $img->image_url }}">
                            <img src="{{ $img->image_url }}" alt="Trip photo" loading="lazy">
                        </a>
                    </div>
                @empty
                    <div class="empty-message">No travel photos uploaded.</div>
                @endforelse
            </div>
        </div>

        <div class="review-section">
            <h4 class="section-heading"><i class="fa fa-shield"></i> Consent Information</h4>
            <div class="section-content">
                <div class="detail-grid">
                    <div class="detail-item"><label>Publish Consent</label><div class="value {{ $data->consent ? 'consent-yes' : 'consent-no' }}">{{ $data->consent ? 'Granted' : 'Not granted' }}</div></div>
                    <div class="detail-item"><label>Contact Consent</label><div class="value {{ $data->contact_consent ? 'consent-yes' : 'consent-no' }}">{{ $data->contact_consent ? 'Granted' : 'Not granted' }}</div></div>
                    <div class="detail-item"><label>Helpful Votes</label><div class="value">{{ $data->usefulness ?? 0 }}</div></div>
                    <div class="detail-item"><label>Created At</label><div class="value">{{ $data->created_at ? $data->created_at->format('d M Y, h:i A') : '-' }}</div></div>
                    <div class="detail-item"><label>Last Updated</label><div class="value">{{ $data->updated_at ? $data->updated_at->format('d M Y, h:i A') : '-' }}</div></div>
                </div>
            </div>
        </div>
    </div>

    <div id="gallery_viewer">
        <button type="button" class="gv-close" title="Close">&times;</button>
        <button type="button" class="gv-prev" title="Previous">&#8249;</button>
        <img src="" alt="Photo preview">
        <button type="button" class="gv-next" title="Next">&#8250;</button>
        <span class="gv-count"></span>
    </div>

    <script>
        (function() {
            const links = Array.from(document.querySelectorAll('.gallery-grid a'));
            if (!links.length) return;
            const viewer = document.getElementById('gallery_viewer');
            const bigImg = viewer.querySelector('img');
            const count = viewer.querySelector('.gv-count');
            const urls = links.map(a => a.href);
            let current = 0;
            function show(i) {
                current = (i + urls.length) % urls.length;
                bigImg.src = urls[current];
                count.textContent = (current + 1) + ' / ' + urls.length;
            }
            function close() { viewer.classList.remove('open'); }
            links.forEach((a,i) => a.addEventListener('click',e => { e.preventDefault(); show(i); viewer.classList.add('open'); }));
            viewer.querySelector('.gv-close').addEventListener('click',close);
            viewer.querySelector('.gv-prev').addEventListener('click',() => show(current - 1));
            viewer.querySelector('.gv-next').addEventListener('click',() => show(current + 1));
            viewer.addEventListener('click',e => { if (e.target === viewer) close(); });
            document.addEventListener('keydown',e => {
                if (!viewer.classList.contains('open')) return;
                if (e.key === 'Escape') close();
                if (e.key === 'ArrowLeft') show(current - 1);
                if (e.key === 'ArrowRight') show(current + 1);
            });
        })();
    </script>
@endsection