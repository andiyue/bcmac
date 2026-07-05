@extends('layouts.admin')

@section('title', 'Devotionals')

@section('content')
<div class="admin-header d-flex justify-content-between align-items-center mb-4">
    <h1 class="fw-bold"><i class="fas fa-book-open me-2"></i>Manage Devotionals</h1>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addDevotionalModal">
        <i class="fas fa-plus-circle me-1"></i> Add New Devotional
    </button>
</div>

<!-- Error Messages -->
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- ✅ Devotionals Table -->
<div class="table-responsive">
    <table class="table table-striped table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>Title</th>
                <th>Date</th>
                <th>Author</th>
                <th>Featured</th>
                <th class="text-center">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($devotionals as $devotional)
            <tr>
                <td>{{ $devotional->title }}</td>
                <td>{{ \Carbon\Carbon::parse($devotional->devotional_date)->format('M d, Y') }}</td>
                <td>{{ $devotional->author ?? 'Anonymous' }}</td>
                <td>
                    @if($devotional->is_featured)
                        <span class="badge bg-success">Yes</span>
                    @else
                        <span class="badge bg-secondary">No</span>
                    @endif
                </td>
                <td class="text-center">
                    <button class="btn btn-sm btn-warning edit-btn"
                        data-bs-toggle="modal"
                        data-bs-target="#editDevotionalModal"
                        data-id="{{ $devotional->id }}"
                        data-title="{{ $devotional->title }}"
                        data-date="{{ $devotional->devotional_date }}"
                        data-scripture="{{ $devotional->scripture }}"
                        data-message="{{ $devotional->message }}"
                        data-reflection="{{ $devotional->reflection }}"
                        data-author="{{ $devotional->author }}"
                        data-featured="{{ $devotional->is_featured }}">
                        <i class="fas fa-edit"></i>
                    </button>

                    <form action="{{ route('admin.devotionals.destroy', $devotional) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this devotional?')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center py-4">No devotionals found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">
    {{ $devotionals->links() }}
</div>

<!-- 🟩 ADD DEVOTIONAL MODAL -->
<div class="modal fade" id="addDevotionalModal" tabindex="-1" aria-labelledby="addDevotionalModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content shadow-lg">
      <form action="{{ route('admin.devotionals.store') }}" method="POST">
        @csrf
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title"><i class="fas fa-plus-circle me-2"></i>Add New Devotional</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label fw-bold">Title *</label>
              <input type="text" name="title" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-bold">Date *</label>
              <input type="date" name="devotional_date" class="form-control" required>
            </div>

            <div class="col-12">
              <label class="form-label fw-bold">Scripture *</label>
              <textarea name="scripture" id="verse-text" rows="3" class="form-control" required></textarea>
              <input type="hidden" name="verse_image" id="verse-image-url">
            </div>
            <div class="col-12">
              <label class="form-label fw-bold">Message *</label>
              <textarea name="message" rows="4" class="form-control" required></textarea>
            </div>
            <div class="col-12">
              <label class="form-label fw-bold">Reflection</label>
              <textarea name="reflection" rows="3" class="form-control"></textarea>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-bold">Author</label>
              <input type="text" name="author" class="form-control">
            </div>
            <div class="col-md-6 d-flex align-items-center mt-3">
              <div class="form-check">
                <input type="checkbox" name="is_featured" value="1" class="form-check-input" id="addFeatured">
                <label for="addFeatured" class="form-check-label fw-bold">Featured</label>
              </div>
            </div>
          </div>

          <!-- ✅ Verse with Background Image -->
          <div id="verse-image" class="my-4">
              <div class="overlay"></div>
              <div class="verse-text-container">
                  <p class="verse-text"></p>
                  <p class="verse-ref"></p>
              </div>
          </div>

          <!-- 🕊️ Verse Generator Section -->
          <div id="verse-container" style="text-align:center; margin-top:2rem;">
              <button id="generate-btn" type="button" class="btn btn-warning fw-bold">
                  <i class="fas fa-sync-alt me-1"></i> Generate New Verse
              </button>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Create Devotional</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", () => {
    const imageContainer = document.getElementById("verse-image");
    const verseTextEl = document.querySelector(".verse-text");
    const verseRefEl = document.querySelector(".verse-ref");
    const titleInput = document.querySelector('input[name="title"]');
    const scriptureArea = document.querySelector('textarea[name="scripture"]');
    const messageArea = document.querySelector('textarea[name="message"]');
    const reflectionArea = document.querySelector('textarea[name="reflection"]');
    const generateBtn = document.getElementById("generate-btn");

    const usedVerses = new Set();

    async function fetchRandomVerse() {
        try {
            const response = await fetch("https://labs.bible.org/api/?passage=random&type=json");
            const data = await response.json();
            const verse = data[0];
            const verseKey = `${verse.bookname}-${verse.chapter}-${verse.verse}`;

            if (usedVerses.has(verseKey)) return fetchRandomVerse();
            usedVerses.add(verseKey);

            const verseText = verse.text;
            const verseRef = `${verse.bookname} ${verse.chapter}:${verse.verse}`;

            verseTextEl.textContent = `"${verseText}"`;
            verseRefEl.textContent = verseRef;
            scriptureArea.value = `"${verseText}" — ${verseRef}`;

            generateImageWithVerse();
            generateContentFromVerse(verseText, verse.bookname, verse.chapter, verse.verse);
        } catch (error) {
            console.error("Error fetching verse:", error);
        }
    }

    function generateContentFromVerse(text, book, chapter, verseNum) {
        const lower = text.toLowerCase();
        let theme = "Faith";
        let title = "";

        if (lower.includes("trust")) { theme = "Trust"; title = "Trusting God in Uncertain Times"; }
        else if (lower.includes("love")) { theme = "Love"; title = "The Power of God's Love"; }
        else if (lower.includes("light")) { theme = "Light"; title = "Walking in God's Light"; }
        else if (lower.includes("strength")) { theme = "Strength"; title = "Finding Strength in the Lord"; }
        else if (lower.includes("peace")) { theme = "Peace"; title = "Peace Beyond Understanding"; }
        else if (lower.includes("hope")) { theme = "Hope"; title = "Holding on to Hope"; }
        else if (lower.includes("joy")) { theme = "Joy"; title = "Choosing Joy in Every Season"; }
        else if (lower.includes("grace")) { theme = "Grace"; title = "Living in God's Grace"; }
        else if (lower.includes("fear")) { theme = "Fear"; title = "Overcoming Fear Through Faith"; }
        else { title = "Daily Bread of " + theme; }

        titleInput.value = title;

        messageArea.value = `In ${book} ${chapter}:${verseNum}, God reminds us about ${theme.toLowerCase()}.\n"${text}"\nThis passage calls us to embrace ${theme.toLowerCase()} in our walk with Him.`;

        reflectionArea.value = `Take a moment to reflect: How is God speaking to you about ${theme.toLowerCase()} today?\nPray and ask the Lord to help you live by His Word from ${book} ${chapter}:${verseNum}.`;
    }

    function generateImageWithVerse() {
        const themes = [
            "faith", "bible", "sunrise", "mountain", "light", "cross",
            "church", "prayer", "hope", "forest", "ocean", "sky", "hands", "peace",
            "nature", "clouds", "stars", "sunset", "landscape", "calm", "spiritual"
        ];
        
        // Get random theme
        const randomTheme = themes[Math.floor(Math.random() * themes.length)];
        
        // Multiple cache-busting parameters
        const timestamp = Date.now();
        const randomSeed = Math.floor(Math.random() * 100000);
        const imageUrl = `https://source.unsplash.com/1600x900/?${randomTheme},christian&t=${timestamp}&r=${randomSeed}`;

        // Store image URL in hidden input
        document.getElementById('verse-image-url').value = imageUrl;

        // Add loading state
        imageContainer.style.opacity = '0.5';
        
        const img = new Image();
        img.src = imageUrl;
        img.onload = () => {
            imageContainer.style.backgroundImage = `url('${imageUrl}')`;
            imageContainer.style.opacity = '1';
        };
        img.onerror = () => {
            // Fallback with random backup images
            const fallbackImages = [
                'https://images.unsplash.com/photo-1507699622108-4be3abd695ad',
                'https://images.unsplash.com/photo-1501594907352-04cda38ebc29',
                'https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05',
                'https://images.unsplash.com/photo-1506905925346-21bda4d32df4'
            ];
            const fallback = fallbackImages[Math.floor(Math.random() * fallbackImages.length)];
            const fallbackUrl = `${fallback}?auto=format&fit=crop&w=1600&q=80&${timestamp}`;
            
            // Store fallback URL
            document.getElementById('verse-image-url').value = fallbackUrl;
            
            imageContainer.style.backgroundImage = `url('${fallbackUrl}')`;
            imageContainer.style.opacity = '1';
        };
    }

    generateBtn.addEventListener("click", fetchRandomVerse);
    fetchRandomVerse();
});
</script>


<style>
#verse-image {
    width: 100%;
    height: 420px;
    background-size: cover;
    background-position: center;
    position: relative;
    border-radius: 15px;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.8s ease-in-out;
}

#verse-image .overlay {
    position: absolute;
    top: 0; left: 0;
    right: 0; bottom: 0;
    background: rgba(0, 0, 0, 0.45);
}

.verse-text-container {
    position: relative;
    z-index: 2;
    color: #fff;
    text-align: center;
    padding: 25px;
    max-width: 80%;
    font-family: 'Georgia', serif;
}

.verse-text {
    font-size: 1.5rem;
    line-height: 1.6;
    font-style: italic;
    margin-bottom: 0.5rem;
}

.verse-ref {
    font-size: 1.1rem;
    font-weight: bold;
}
</style>

@endsection

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@endpush