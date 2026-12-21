@php
  $socialRows = collect($socialMediaItems ?? [])->map(function ($item) {
    $platform = ($item->social_media_platform_id === 'Other' && !empty($item->platform_name))
      ? $item->platform_name
      : ($item->social_media_platform_name ?: ($item->platform_name ?: 'Social Media'));
    return (object) [
      'platform' => $platform,
      'link' => $item->link ?? '',
    ];
  })->filter(function ($item) {
    return trim((string) $item->link) !== '';
  })->values();

  if ($socialRows->isEmpty() && !empty($legacyDetails)) {
    $legacyMap = [
      'Facebook' => $legacyDetails->facebook_link ?? '',
      'LinkedIn' => $legacyDetails->linkedin_link ?? '',
      'Twitter (X)' => $legacyDetails->twitter_link ?? '',
    ];
    if (!empty($includeWebsiteFallback)) {
      $legacyMap['Website'] = $legacyDetails->website ?? '';
    }
    foreach ($legacyMap as $label => $val) {
      if (trim((string) $val) !== '') {
        $socialRows->push((object) ['platform' => $label, 'link' => $val]);
      }
    }
  }
@endphp
<div class="col-xl-12">
  <div class="s-card form-card">
    <h3>Social Media</h3>
    <div class="form-grid">
      <div class="row g-4">
        @if($socialRows->isNotEmpty())
          @foreach($socialRows as $social)
            <div class="col-md-6">
              <div class="form-field">
                <label>Social Media Platform</label>
                <div class="form-input">{{ $social->platform }} &nbsp;</div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-field">
                <label>Profile URL / Username / Handle</label>
                <div class="form-input">
                  @if(preg_match('#^https?://#i', trim((string) $social->link)))
                    <a href="{{ $social->link }}" target="_blank" rel="noopener noreferrer" class="table-link">{{ $social->link }}</a>
                  @else
                    {{ $social->link }}
                  @endif
                  &nbsp;
                </div>
              </div>
            </div>
          @endforeach
        @else
          <div class="col-md-12">
            <div class="form-field">
              <label>Social Media Profiles</label>
              <div class="form-input text-muted">No social media profiles added.</div>
            </div>
          </div>
        @endif
      </div>
    </div>
  </div>
</div>
