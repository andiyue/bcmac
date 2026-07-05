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
      <form action="{{ route('admin.devotionals.store') }}" method="POST" enctype="multipart/form-data" id="devotional-form">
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
              <input type="hidden" name="verse_image" id="verse-image-data">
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

          <!-- Hidden Canvas for generating image -->
          <canvas id="verse-canvas" style="display: none;"></canvas>

          <!-- 🕊️ Image Source Selection -->
          <div class="mb-3">
              <label class="form-label fw-bold">Image Source *</label>
              <div class="btn-group w-100" role="group">
                  <input type="radio" class="btn-check" name="imageSource" id="autoImageSource" value="auto" checked>
                  <label class="btn btn-outline-primary" for="autoImageSource">
                      <i class="fas fa-magic me-1"></i> Auto Generate
                  </label>

                  <input type="radio" class="btn-check" name="imageSource" id="manualImageSource" value="manual">
                  <label class="btn btn-outline-primary" for="manualImageSource">
                      <i class="fas fa-upload me-1"></i> Upload Image
                  </label>
              </div>
          </div>

          <!-- 🕊️ Verse Generator Section (Auto) -->
          <div id="auto-generate-container" class="text-center mt-3">
              <button id="generate-btn" type="button" class="btn btn-warning fw-bold">
                  <i class="fas fa-sync-alt me-1"></i> Generate New Verse
              </button>
          </div>

          <!-- 📤 Manual Image Upload Section -->
          <div id="manual-upload-container" class="mt-3" style="display: none;">
              <label class="form-label fw-bold">Upload Background Image</label>
              <input type="file" id="manual-image-input" accept="image/*" class="form-control mb-2">
              <small class="text-muted">Recommended: 1600x900px or larger. Will be automatically resized.</small>
              <div class="mt-2">
                  <button id="use-uploaded-btn" type="button" class="btn btn-success fw-bold" style="display: none;">
                      <i class="fas fa-check me-1"></i> Use This Image
                  </button>
              </div>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary" id="submit-btn">
            <span class="spinner-border spinner-border-sm d-none" id="submit-spinner"></span>
            Create Devotional
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- 🟩 EDIT DEVOTIONAL MODAL -->
<div class="modal fade" id="editDevotionalModal" tabindex="-1" aria-labelledby="editDevotionalModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content shadow-lg">
      <form action="" method="POST" enctype="multipart/form-data" id="edit-devotional-form">
        @csrf
        @method('PUT')
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Edit Devotional</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label fw-bold">Title *</label>
              <input type="text" name="title" id="edit-title" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-bold">Date *</label>
              <input type="date" name="devotional_date" id="edit-date" class="form-control" required>
            </div>

            <div class="col-12">
              <label class="form-label fw-bold">Scripture *</label>
              <textarea name="scripture" id="edit-verse-text" rows="3" class="form-control" required></textarea>
              <input type="hidden" name="verse_image" id="edit-verse-image-data">
            </div>
            <div class="col-12">
              <label class="form-label fw-bold">Message *</label>
              <textarea name="message" id="edit-message" rows="4" class="form-control" required></textarea>
            </div>
            <div class="col-12">
              <label class="form-label fw-bold">Reflection</label>
              <textarea name="reflection" id="edit-reflection" rows="3" class="form-control"></textarea>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-bold">Author</label>
              <input type="text" name="author" id="edit-author" class="form-control">
            </div>
            <div class="col-md-6 d-flex align-items-center mt-3">
              <div class="form-check">
                <input type="checkbox" name="is_featured" value="1" id="edit-featured" class="form-check-input">
                <label for="edit-featured" class="form-check-label fw-bold">Featured</label>
              </div>
            </div>
          </div>

          <!-- ✅ Verse with Background Image -->
          <div id="edit-verse-image" class="my-4">
              <div class="overlay"></div>
              <div class="verse-text-container">
                  <p class="verse-text" id="edit-verse-text-display"></p>
                  <p class="verse-ref" id="edit-verse-ref-display"></p>
              </div>
          </div>

          <!-- Hidden Canvas for generating image -->
          <canvas id="edit-verse-canvas" style="display: none;"></canvas>

          <!-- 🕊️ Image Source Selection -->
          <div class="mb-3">
              <label class="form-label fw-bold">Image Source *</label>
              <div class="btn-group w-100" role="group">
                  <input type="radio" class="btn-check" name="editImageSource" id="editAutoImageSource" value="auto" checked>
                  <label class="btn btn-outline-primary" for="editAutoImageSource">
                      <i class="fas fa-magic me-1"></i> Auto Generate
                  </label>

                  <input type="radio" class="btn-check" name="editImageSource" id="editManualImageSource" value="manual">
                  <label class="btn btn-outline-primary" for="editManualImageSource">
                      <i class="fas fa-upload me-1"></i> Upload Image
                  </label>
              </div>
          </div>

          <!-- 🕊️ Verse Generator Section (Auto) -->
          <div id="edit-auto-generate-container" class="text-center mt-3">
              <button id="edit-generate-btn" type="button" class="btn btn-warning fw-bold">
                  <i class="fas fa-sync-alt me-1"></i> Generate New Verse
              </button>
          </div>

          <!-- 📤 Manual Image Upload Section -->
          <div id="edit-manual-upload-container" class="mt-3" style="display: none;">
              <label class="form-label fw-bold">Upload Background Image</label>
              <input type="file" id="edit-manual-image-input" accept="image/*" class="form-control mb-2">
              <small class="text-muted">Recommended: 1600x900px or larger. Will be automatically resized.</small>
              <div class="mt-2">
                  <button id="edit-use-uploaded-btn" type="button" class="btn btn-success fw-bold" style="display: none;">
                      <i class="fas fa-check me-1"></i> Use This Image
                  </button>
              </div>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary" id="edit-submit-btn">
            <span class="spinner-border spinner-border-sm d-none" id="edit-submit-spinner"></span>
            Update Devotional
          </button>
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
    const canvas = document.getElementById("verse-canvas");
    const ctx = canvas.getContext("2d");
    const form = document.getElementById("devotional-form");
    const submitBtn = document.getElementById("submit-btn");
    const submitSpinner = document.getElementById("submit-spinner");

    const usedVerses = new Set();
    let currentBackgroundUrl = "";
    let currentVerseText = "";
    let currentVerseRef = "";
    let imageLoadAttempts = 0;
    let isManualMode = false;
    let uploadedImageFile = null;

    // Image source toggle elements
    const autoImageSource = document.getElementById('autoImageSource');
    const manualImageSource = document.getElementById('manualImageSource');
    const autoGenerateContainer = document.getElementById('auto-generate-container');
    const manualUploadContainer = document.getElementById('manual-upload-container');
    const manualImageInput = document.getElementById('manual-image-input');
    const useUploadedBtn = document.getElementById('use-uploaded-btn');

    // Set canvas size
    canvas.width = 1600;
    canvas.height = 900;

    // Enhanced image themes with more variety
    const imageThemes = {
        faith: ['faith+journey', 'praying+hands', 'open+bible', 'church+sunrise', 'faithful+worship'],
        love: ['compassion+care', 'loving+kindness', 'heart+hands', 'family+love', 'tender+embrace'],
        hope: ['dawn+horizon', 'new+beginning', 'bright+future', 'hopeful+sky', 'sunrise+mountain'],
        peace: ['calm+water', 'serene+landscape', 'peaceful+nature', 'tranquil+lake', 'quiet+meadow'],
        strength: ['strong+mountain', 'powerful+waterfall', 'mighty+tree', 'resilient+oak', 'standing+firm'],
        joy: ['celebration+light', 'joyful+worship', 'happy+gathering', 'cheerful+nature', 'radiant+flowers'],
        light: ['morning+light', 'golden+rays', 'sunbeams+forest', 'divine+glow', 'radiant+dawn'],
        grace: ['gentle+rain', 'flowing+water', 'graceful+landscape', 'soft+clouds', 'tender+light'],
        trust: ['safe+path', 'guiding+light', 'secure+anchor', 'faithful+guide', 'steady+foundation'],
        wisdom: ['ancient+tree', 'wise+counsel', 'knowledge+light', 'understanding+path', 'insight+dawn'],
        courage: ['brave+heart', 'fearless+journey', 'bold+adventure', 'confident+path', 'strong+spirit'],
        mercy: ['forgiving+heart', 'compassionate+care', 'merciful+grace', 'tender+kindness', 'gentle+love'],
        victory: ['triumphant+peak', 'winning+crown', 'overcoming+mountain', 'victorious+sunrise', 'conquering+heights'],
        prayer: ['reverent+worship', 'quiet+prayer', 'meditation+nature', 'spiritual+solitude', 'devoted+faith'],
        blessing: ['abundant+harvest', 'blessed+garden', 'fruitful+tree', 'prosperous+field', 'grateful+bounty']
    };

    // Meaningful devotional templates
    const devotionalTemplates = {
        faith: {
            titles: [
                'Walking by Faith, Not by Sight',
                'When Faith Moves Mountains',
                'Trusting God in the Unknown',
                'The Power of Unwavering Faith',
                'Faith That Transforms Lives'
            ],
            messages: [
                'Faith is not about having all the answers, but trusting the One who does. When we step out in faith, God meets us exactly where we are and carries us through every challenge.',
                'True faith begins when we stop relying on our own understanding and start trusting in God\'s perfect plan. He is always faithful, even when the path ahead seems unclear.',
                'In moments of doubt, faith becomes our anchor. It reminds us that God\'s promises are true and His timing is perfect. Trust Him with your whole heart today.',
                'Faith transforms ordinary moments into extraordinary testimonies. When we believe in God\'s power, He does immeasurably more than we could ask or imagine.'
            ],
            reflections: [
                'What area of your life requires a step of faith today? Ask God to strengthen your trust in Him.',
                'Reflect on a time when God proved faithful in your life. Let that memory encourage your faith today.',
                'Is fear holding you back from trusting God fully? Surrender your worries to Him in prayer.',
                'How can you exercise your faith in a practical way today? Take one step of obedience.'
            ]
        },
        love: {
            titles: [
                'Loved Beyond Measure',
                'The Greatest of These is Love',
                'Experiencing God\'s Unfailing Love',
                'Love That Never Lets Go',
                'Walking in Divine Love'
            ],
            messages: [
                'God\'s love is not based on what we do but on who He is. His love is unconditional, unwavering, and unending. You are deeply loved, right here, right now.',
                'Love is the heart of the Gospel. When we truly understand how much God loves us, it transforms how we love others. His love flows through us to a hurting world.',
                'Nothing can separate you from God\'s love. No mistake, no failure, no circumstance. His love reaches into the deepest places of your heart and brings healing.',
                'God\'s love is not just a feeling—it\'s an action. He demonstrated His love by sending Jesus. Let His love inspire you to love others sacrificially today.'
            ],
            reflections: [
                'How does knowing God\'s love for you change your perspective today? Spend time thanking Him.',
                'Who in your life needs to experience God\'s love through you? Ask Him to show you how to reach out.',
                'Meditate on the depth of God\'s love. How can you extend that same love to yourself and others?',
                'What barriers are preventing you from receiving God\'s love? Invite Him to break them down.'
            ]
        },
        hope: {
            titles: [
                'Hope for a Brighter Tomorrow',
                'When Hope Seems Lost',
                'The Anchor of Our Hope',
                'Living with Eternal Hope',
                'Hope That Never Disappoints'
            ],
            messages: [
                'Hope is not wishful thinking—it\'s confident expectation in God\'s promises. No matter how dark the night, morning always comes. Hold on to hope.',
                'In Christ, we have a living hope that transcends our circumstances. This hope anchors our souls and reminds us that our best days are still ahead.',
                'When everything around you feels uncertain, hope in God remains steadfast. He is working all things together for your good, even when you can\'t see it.',
                'Hope doesn\'t deny the pain of today, but it looks forward to the promise of tomorrow. God is making all things new, including you.'
            ],
            reflections: [
                'What situation in your life needs an injection of hope? Bring it before God in prayer today.',
                'How has God given you hope in the past? Let those testimonies strengthen your faith now.',
                'Where do you need to replace worry with hope? Ask God to renew your perspective.',
                'How can you be a bearer of hope to someone who is struggling today?'
            ]
        },
        peace: {
            titles: [
                'Peace in the Storm',
                'The Prince of Peace',
                'Finding Rest for Your Soul',
                'Peace That Surpasses Understanding',
                'When God Calms the Chaos'
            ],
            messages: [
                'True peace isn\'t found in the absence of trouble, but in the presence of God. He speaks peace into your storms and brings calm to your anxious heart.',
                'Jesus offers a peace the world cannot give or take away. This peace guards your heart and mind, even when circumstances are overwhelming.',
                'In the rush of life, God invites you to find rest in Him. His peace restores your soul and gives you strength for the journey ahead.',
                'Peace comes from knowing that God is in control. When you surrender your worries to Him, He replaces your anxiety with His perfect peace.'
            ],
            reflections: [
                'What is robbing you of peace today? Give it to God and ask Him to fill you with His peace.',
                'How can you cultivate more moments of peace in your daily routine? Prioritize time with God.',
                'Reflect on a time when God brought peace to a chaotic situation. Thank Him for His faithfulness.',
                'Who around you needs peace? Pray for them and be an instrument of God\'s peace in their life.'
            ]
        },
        strength: {
            titles: [
                'When Weakness Becomes Strength',
                'The Lord is My Strength',
                'Finding Strength in Surrender',
                'Renewed Strength for Today',
                'Strong in the Lord\'s Might'
            ],
            messages: [
                'God\'s strength is made perfect in our weakness. When you feel inadequate, that\'s when His power shines brightest through you. Lean on Him today.',
                'You don\'t have to be strong enough on your own. God\'s strength is available to you in every moment. He empowers you to do what seems impossible.',
                'True strength comes from abiding in Christ. Apart from Him, we can do nothing, but in Him, we can do all things through His power.',
                'When you are weary, God renews your strength. Wait on Him, and He will lift you up on wings like eagles to soar above your challenges.'
            ],
            reflections: [
                'Where do you feel weak today? Ask God to be your strength in that area.',
                'How have you seen God\'s strength carry you through difficult times? Give Him praise.',
                'What challenge are you facing that requires divine strength? Trust God to equip you.',
                'How can you encourage someone else who is feeling weak or discouraged today?'
            ]
        },
        joy: {
            titles: [
                'The Joy of the Lord',
                'Choosing Joy in Every Season',
                'Joy Unspeakable and Full of Glory',
                'When Joy Becomes Your Strength',
                'Finding Joy in God\'s Presence'
            ],
            messages: [
                'Joy is not dependent on circumstances—it flows from knowing God. His joy is your strength, lifting you above trials and filling your heart with gladness.',
                'The joy of the Lord is not fleeting happiness but deep-rooted contentment in His goodness. This joy sustains you through every season of life.',
                'God wants to restore the joy of your salvation. Come into His presence with thanksgiving, and let His joy overflow in your heart.',
                'Joy is a choice to focus on God\'s blessings rather than life\'s burdens. When you choose joy, you experience His strength and peace in new ways.'
            ],
            reflections: [
                'What blessings can you thank God for today? Let gratitude restore your joy.',
                'How can you maintain joy even in difficult circumstances? Ask God to help you see His goodness.',
                'Is there something stealing your joy? Surrender it to God and ask Him to renew your spirit.',
                'How can you spread joy to others today? Be intentional about sharing God\'s love.'
            ]
        }
    };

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

            currentVerseText = verseText;
            currentVerseRef = verseRef;

            verseTextEl.textContent = `"${verseText}"`;
            verseRefEl.textContent = verseRef;
            scriptureArea.value = `"${verseText}" — ${verseRef}`;

            // Generate content first to determine theme
            const theme = generateContentFromVerse(verseText, verse.bookname, verse.chapter, verse.verse);
            
            // Then generate image based on theme
            await generateImageWithVerse(theme);
        } catch (error) {
            console.error("Error fetching verse:", error);
        }
    }

    function generateContentFromVerse(text, book, chapter, verseNum) {
        const lower = text.toLowerCase();
        let theme = 'faith';
        
        // Determine theme from verse content
        if (lower.includes('love') || lower.includes('beloved') || lower.includes('compassion')) theme = 'love';
        else if (lower.includes('hope') || lower.includes('promise') || lower.includes('future')) theme = 'hope';
        else if (lower.includes('peace') || lower.includes('rest') || lower.includes('calm')) theme = 'peace';
        else if (lower.includes('strength') || lower.includes('mighty') || lower.includes('power')) theme = 'strength';
        else if (lower.includes('joy') || lower.includes('rejoice') || lower.includes('glad')) theme = 'joy';
        else if (lower.includes('light') || lower.includes('lamp') || lower.includes('shine')) theme = 'light';
        else if (lower.includes('grace') || lower.includes('merciful') || lower.includes('forgive')) theme = 'grace';
        else if (lower.includes('trust') || lower.includes('confidence') || lower.includes('rely')) theme = 'trust';
        else if (lower.includes('wisdom') || lower.includes('knowledge') || lower.includes('understand')) theme = 'wisdom';
        else if (lower.includes('courage') || lower.includes('fear not') || lower.includes('bold')) theme = 'courage';
        else if (lower.includes('prayer') || lower.includes('pray') || lower.includes('intercession')) theme = 'prayer';
        else if (lower.includes('bless') || lower.includes('favor') || lower.includes('prosper')) theme = 'blessing';

        const template = devotionalTemplates[theme] || devotionalTemplates['faith'];
        
        // Use current date and time to ensure uniqueness
        const now = new Date();
        const uniqueSeed = now.getTime() + Math.random();
        const titleIndex = Math.floor(uniqueSeed % template.titles.length);
        const messageIndex = Math.floor((uniqueSeed * 7) % template.messages.length);
        const reflectionIndex = Math.floor((uniqueSeed * 13) % template.reflections.length);

        titleInput.value = template.titles[titleIndex];
        
        const message = `${template.messages[messageIndex]}\n\nIn ${book} ${chapter}:${verseNum}, God speaks powerfully about ${theme}. "${text}"\n\nThis verse calls us to embrace ${theme} not just as a concept, but as a living reality in our daily walk with Christ.`;
        messageArea.value = message;

        const reflection = `${template.reflections[reflectionIndex]}\n\nAs you meditate on ${book} ${chapter}:${verseNum} today, ask the Holy Spirit to reveal fresh insights about ${theme}. Journal your thoughts and commit to taking one actionable step in response to God's Word.`;
        reflectionArea.value = reflection;

        return theme;
    }

    async function generateImageWithVerse(theme) {
        const themeVariations = imageThemes[theme] || imageThemes['faith'];
        
        // Create unique seed based on current timestamp and random number
        const timestamp = Date.now();
        const randomSeed = Math.floor(Math.random() * 1000000);
        const variationIndex = Math.floor((timestamp + randomSeed) % themeVariations.length);
        const selectedTheme = themeVariations[variationIndex];
        
        // Add additional randomization parameters
        const orientation = ['landscape', 'nature', 'scenery'][Math.floor(Math.random() * 3)];
        const imageUrl = `https://source.unsplash.com/1600x900/?${selectedTheme},${orientation},inspirational&sig=${timestamp}-${randomSeed}`;

        currentBackgroundUrl = imageUrl;
        imageContainer.style.opacity = '0.5';
        imageLoadAttempts = 0;
        
        return loadImageWithRetry(imageUrl);
    }

    async function loadImageWithRetry(imageUrl) {
        return new Promise((resolve) => {
            const img = new Image();
            img.crossOrigin = "anonymous";
            img.src = imageUrl;
            
            img.onload = () => {
                imageContainer.style.backgroundImage = `url('${imageUrl}')`;
                imageContainer.style.opacity = '1';
                generateCanvasImage(img);
                resolve();
            };
            
            img.onerror = async () => {
                imageLoadAttempts++;
                
                if (imageLoadAttempts < 3) {
                    // Try with different parameters
                    const newTimestamp = Date.now() + imageLoadAttempts;
                    const newUrl = imageUrl.replace(/sig=.*$/, `sig=${newTimestamp}-${Math.random()}`);
                    return loadImageWithRetry(newUrl);
                }
                
                // Fallback to high-quality Unsplash photos
                const fallbackCollections = [
                    'https://images.unsplash.com/photo-1506905925346-21bda4d32df4', // mountain
                    'https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05', // nature
                    'https://images.unsplash.com/photo-1501594907352-04cda38ebc29', // landscape
                    'https://images.unsplash.com/photo-1507699622108-4be3abd695ad', // sky
                    'https://images.unsplash.com/photo-1419242902214-272b3f66ee7a', // stars
                    'https://images.unsplash.com/photo-1506905925346-21bda4d32df4', // peaks
                    'https://images.unsplash.com/photo-1441974231531-c6227db76b6e', // forest
                    'https://images.unsplash.com/photo-1502082553048-f009c37129b9', // water
                ];
                
                const fallbackIndex = Math.floor((Date.now() + Math.random()) % fallbackCollections.length);
                const fallback = fallbackCollections[fallbackIndex];
                const fallbackUrl = `${fallback}?auto=format&fit=crop&w=1600&h=900&q=85&${Date.now()}`;
                
                currentBackgroundUrl = fallbackUrl;
                
                const fallbackImg = new Image();
                fallbackImg.crossOrigin = "anonymous";
                fallbackImg.src = fallbackUrl;
                
                fallbackImg.onload = () => {
                    imageContainer.style.backgroundImage = `url('${fallbackUrl}')`;
                    imageContainer.style.opacity = '1';
                    generateCanvasImage(fallbackImg);
                    resolve();
                };
                
                fallbackImg.onerror = () => {
                    console.error("All image sources failed");
                    resolve();
                };
            };
        });
    }

    function generateCanvasImage(backgroundImg) {
        ctx.drawImage(backgroundImg, 0, 0, canvas.width, canvas.height);
        ctx.fillStyle = 'rgba(0, 0, 0, 0.45)';
        ctx.fillRect(0, 0, canvas.width, canvas.height);
        
        ctx.fillStyle = 'white';
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.font = 'italic 48px Georgia, serif';
        
        const maxWidth = canvas.width * 0.8;
        const lineHeight = 70;
        const lines = wrapText(ctx, `"${currentVerseText}"`, maxWidth);
        const totalHeight = lines.length * lineHeight;
        let startY = (canvas.height - totalHeight) / 2;
        
        lines.forEach((line, index) => {
            ctx.fillText(line, canvas.width / 2, startY + (index * lineHeight));
        });
        
        ctx.font = 'bold 36px Georgia, serif';
        ctx.fillText(currentVerseRef, canvas.width / 2, startY + totalHeight + 60);
        
        const imageData = canvas.toDataURL('image/jpeg', 0.9);
        document.getElementById('verse-image-data').value = imageData;
    }

    function wrapText(context, text, maxWidth) {
        const words = text.split(' ');
        const lines = [];
        let currentLine = words[0];

        for (let i = 1; i < words.length; i++) {
            const word = words[i];
            const width = context.measureText(currentLine + " " + word).width;
            if (width < maxWidth) {
                currentLine += " " + word;
            } else {
                lines.push(currentLine);
                currentLine = word;
            }
        }
        lines.push(currentLine);
        return lines;
    }

    // Update verse text when scripture is manually entered
    scriptureArea.addEventListener('input', () => {
        const scriptureValue = scriptureArea.value.trim();
        if (scriptureValue && isManualMode) {
            // Try to extract verse text and reference
            const match = scriptureValue.match(/["'](.+?)["']\s*[—–-]\s*(.+)/i);
            if (match) {
                currentVerseText = match[1];
                currentVerseRef = match[2];
                verseTextEl.textContent = `"${currentVerseText}"`;
                verseRefEl.textContent = currentVerseRef;
            } else {
                // If no format match, use the whole text
                const parts = scriptureValue.split(/[—–-]/);
                if (parts.length >= 2) {
                    currentVerseText = parts[0].replace(/["']/g, '').trim();
                    currentVerseRef = parts.slice(1).join('—').trim();
                    verseTextEl.textContent = `"${currentVerseText}"`;
                    verseRefEl.textContent = currentVerseRef;
                } else {
                    currentVerseText = scriptureValue.replace(/["']/g, '').trim();
                    verseTextEl.textContent = `"${currentVerseText}"`;
                    verseRefEl.textContent = '';
                }
            }
            
            // If image is already uploaded, regenerate canvas
            if (uploadedImageFile && currentVerseText) {
                const reader = new FileReader();
                reader.onload = (event) => {
                    const img = new Image();
                    img.onload = () => {
                        generateCanvasImageFromUpload(img);
                    };
                    img.src = event.target.result;
                };
                reader.readAsDataURL(uploadedImageFile);
            }
        }
    });

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        
        const imageData = document.getElementById('verse-image-data').value;
        
        submitBtn.disabled = true;
        submitSpinner.classList.remove('d-none');
        
        if (!imageData) {
            if (isManualMode) {
                alert('Please upload an image and click "Use This Image" button, or switch to Auto Generate mode.');
            } else {
                alert('Please wait for the image to generate');
            }
            submitBtn.disabled = false;
            submitSpinner.classList.add('d-none');
            return;
        }
        
        if (!currentVerseText || !scriptureArea.value.trim()) {
            alert('Please enter scripture text.');
            submitBtn.disabled = false;
            submitSpinner.classList.add('d-none');
            return;
        }
        
        form.submit();
    });

    // Image source toggle handlers
    autoImageSource.addEventListener('change', () => {
        if (autoImageSource.checked) {
            isManualMode = false;
            autoGenerateContainer.style.display = 'block';
            manualUploadContainer.style.display = 'none';
            manualImageInput.value = '';
            useUploadedBtn.style.display = 'none';
            uploadedImageFile = null;
            // Trigger auto-generate if no verse text exists
            if (!currentVerseText) {
                fetchRandomVerse();
            }
        }
    });

    manualImageSource.addEventListener('change', () => {
        if (manualImageSource.checked) {
            isManualMode = true;
            autoGenerateContainer.style.display = 'none';
            manualUploadContainer.style.display = 'block';
            
            // Clear all fields for manual input
            titleInput.value = '';
            scriptureArea.value = '';
            messageArea.value = '';
            reflectionArea.value = '';
            document.querySelector('input[name="author"]').value = '';
            document.getElementById('addFeatured').checked = false;
            
            // Clear verse display
            currentVerseText = '';
            currentVerseRef = '';
            verseTextEl.textContent = 'Upload an image and enter scripture above';
            verseRefEl.textContent = '';
            imageContainer.style.backgroundImage = 'none';
            imageContainer.style.opacity = '1';
            
            // Clear image data
            document.getElementById('verse-image-data').value = '';
            manualImageInput.value = '';
            useUploadedBtn.style.display = 'none';
            uploadedImageFile = null;
        }
    });

    // Manual image upload handler
    manualImageInput.addEventListener('change', (e) => {
        const file = e.target.files[0];
        if (file) {
            // Validate file type
            if (!file.type.startsWith('image/')) {
                alert('Please select a valid image file.');
                manualImageInput.value = '';
                return;
            }

            // Validate file size (max 10MB)
            if (file.size > 10 * 1024 * 1024) {
                alert('Image file is too large. Please select an image smaller than 10MB.');
                manualImageInput.value = '';
                return;
            }

            uploadedImageFile = file;

            // Preview the image
            const reader = new FileReader();
            reader.onload = (event) => {
                const previewUrl = event.target.result;
                imageContainer.style.backgroundImage = `url('${previewUrl}')`;
                imageContainer.style.opacity = '0.5';
                
                // Show "Use This Image" button
                useUploadedBtn.style.display = 'inline-block';
                
                // Update verse text if it exists
                if (currentVerseText) {
                    verseTextEl.textContent = `"${currentVerseText}"`;
                    verseRefEl.textContent = currentVerseRef;
                } else {
                    verseTextEl.textContent = 'Enter scripture above';
                    verseRefEl.textContent = '';
                }
            };
            reader.readAsDataURL(file);
        }
    });

    // Use uploaded image button handler
    useUploadedBtn.addEventListener('click', () => {
        if (!uploadedImageFile) {
            alert('Please upload an image first.');
            return;
        }

        if (!currentVerseText) {
            alert('Please enter scripture text first or generate a verse.');
            return;
        }

        // Create image from uploaded file
        const reader = new FileReader();
        reader.onload = (event) => {
            const img = new Image();
            img.onload = () => {
                // Generate canvas image with uploaded background
                generateCanvasImageFromUpload(img);
                imageContainer.style.opacity = '1';
                useUploadedBtn.innerHTML = '<i class="fas fa-check me-1"></i> Image Ready ✓';
                useUploadedBtn.classList.remove('btn-success');
                useUploadedBtn.classList.add('btn-primary');
            };
            img.src = event.target.result;
        };
        reader.readAsDataURL(uploadedImageFile);
    });

    function generateCanvasImageFromUpload(backgroundImg) {
        // Clear canvas
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        
        // Draw background image (scale to fit canvas)
        const imgAspect = backgroundImg.width / backgroundImg.height;
        const canvasAspect = canvas.width / canvas.height;
        
        let drawWidth = canvas.width;
        let drawHeight = canvas.height;
        let drawX = 0;
        let drawY = 0;
        
        if (imgAspect > canvasAspect) {
            // Image is wider - fit to height
            drawHeight = canvas.height;
            drawWidth = drawHeight * imgAspect;
            drawX = (canvas.width - drawWidth) / 2;
        } else {
            // Image is taller - fit to width
            drawWidth = canvas.width;
            drawHeight = drawWidth / imgAspect;
            drawY = (canvas.height - drawHeight) / 2;
        }
        
        ctx.drawImage(backgroundImg, drawX, drawY, drawWidth, drawHeight);
        
        // Add dark overlay
        ctx.fillStyle = 'rgba(0, 0, 0, 0.45)';
        ctx.fillRect(0, 0, canvas.width, canvas.height);
        
        // Add verse text
        ctx.fillStyle = 'white';
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.font = 'italic 48px Georgia, serif';
        
        const maxWidth = canvas.width * 0.8;
        const lineHeight = 70;
        const lines = wrapText(ctx, `"${currentVerseText}"`, maxWidth);
        const totalHeight = lines.length * lineHeight;
        let startY = (canvas.height - totalHeight) / 2;
        
        lines.forEach((line, index) => {
            ctx.fillText(line, canvas.width / 2, startY + (index * lineHeight));
        });
        
        // Add verse reference
        ctx.font = 'bold 36px Georgia, serif';
        ctx.fillText(currentVerseRef, canvas.width / 2, startY + totalHeight + 60);
        
        // Save to hidden input
        const imageData = canvas.toDataURL('image/jpeg', 0.9);
        document.getElementById('verse-image-data').value = imageData;
    }

    generateBtn.addEventListener("click", fetchRandomVerse);
    
    // Initialize: fetch verse only if auto mode is selected
    if (autoImageSource.checked) {
        fetchRandomVerse();
    }

    // ==================== EDIT MODAL FUNCTIONALITY ====================
    const editImageContainer = document.getElementById("edit-verse-image");
    const editVerseTextEl = document.getElementById("edit-verse-text-display");
    const editVerseRefEl = document.getElementById("edit-verse-ref-display");
    const editTitleInput = document.getElementById("edit-title");
    const editScriptureArea = document.getElementById("edit-verse-text");
    const editMessageArea = document.getElementById("edit-message");
    const editReflectionArea = document.getElementById("edit-reflection");
    const editAuthorInput = document.getElementById("edit-author");
    const editFeaturedCheck = document.getElementById("edit-featured");
    const editGenerateBtn = document.getElementById("edit-generate-btn");
    const editCanvas = document.getElementById("edit-verse-canvas");
    const editCtx = editCanvas.getContext("2d");
    const editForm = document.getElementById("edit-devotional-form");
    const editSubmitBtn = document.getElementById("edit-submit-btn");
    const editSubmitSpinner = document.getElementById("edit-submit-spinner");

    // Edit modal variables
    let editCurrentVerseText = "";
    let editCurrentVerseRef = "";
    let editImageLoadAttempts = 0;
    let editIsManualMode = false;
    let editUploadedImageFile = null;

    // Set canvas size
    editCanvas.width = 1600;
    editCanvas.height = 900;

    // Edit modal image source toggle elements
    const editAutoImageSource = document.getElementById('editAutoImageSource');
    const editManualImageSource = document.getElementById('editManualImageSource');
    const editAutoGenerateContainer = document.getElementById('edit-auto-generate-container');
    const editManualUploadContainer = document.getElementById('edit-manual-upload-container');
    const editManualImageInput = document.getElementById('edit-manual-image-input');
    const editUseUploadedBtn = document.getElementById('edit-use-uploaded-btn');

    // Handle edit button click
    document.querySelectorAll('.edit-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const title = this.getAttribute('data-title');
            const date = this.getAttribute('data-date');
            const scripture = this.getAttribute('data-scripture');
            const message = this.getAttribute('data-message');
            const reflection = this.getAttribute('data-reflection');
            const author = this.getAttribute('data-author');
            const featured = this.getAttribute('data-featured') === '1';

            // Set form action
            editForm.action = `/admin/devotionals/${id}`;

            // Populate fields
            editTitleInput.value = title;
            const editDateInput = document.getElementById("edit-date");
            // Format date for input (YYYY-MM-DD)
            const dateObj = new Date(date);
            const formattedDate = dateObj.toISOString().split('T')[0];
            editDateInput.value = formattedDate;
            editScriptureArea.value = scripture;
            editMessageArea.value = message;
            editReflectionArea.value = reflection;
            editAuthorInput.value = author;
            editFeaturedCheck.checked = featured;

            // Parse scripture to extract verse text and reference
            const scriptureMatch = scripture.match(/["'](.+?)["']\s*[—–-]\s*(.+)/i);
            if (scriptureMatch) {
                editCurrentVerseText = scriptureMatch[1];
                editCurrentVerseRef = scriptureMatch[2];
            } else {
                const parts = scripture.split(/[—–-]/);
                if (parts.length >= 2) {
                    editCurrentVerseText = parts[0].replace(/["']/g, '').trim();
                    editCurrentVerseRef = parts.slice(1).join('—').trim();
                } else {
                    editCurrentVerseText = scripture.replace(/["']/g, '').trim();
                    editCurrentVerseRef = '';
                }
            }

            // Display verse
            editVerseTextEl.textContent = `"${editCurrentVerseText}"`;
            editVerseRefEl.textContent = editCurrentVerseRef;

            // Reset to auto mode
            editAutoImageSource.checked = true;
            editIsManualMode = false;
            editAutoGenerateContainer.style.display = 'block';
            editManualUploadContainer.style.display = 'none';
            editManualImageInput.value = '';
            editUseUploadedBtn.style.display = 'none';
            editUploadedImageFile = null;

            // If there's existing image, try to load it
            editImageContainer.style.backgroundImage = 'none';
            editImageContainer.style.opacity = '0.5';
            document.getElementById('edit-verse-image-data').value = '';
        });
    });

    // Edit modal - Auto generate functionality
    editGenerateBtn.addEventListener("click", async () => {
        try {
            const response = await fetch("https://labs.bible.org/api/?passage=random&type=json");
            const data = await response.json();
            const verse = data[0];

            const verseText = verse.text;
            const verseRef = `${verse.bookname} ${verse.chapter}:${verse.verse}`;

            editCurrentVerseText = verseText;
            editCurrentVerseRef = verseRef;

            editVerseTextEl.textContent = `"${verseText}"`;
            editVerseRefEl.textContent = verseRef;
            editScriptureArea.value = `"${verseText}" — ${verseRef}`;

            // Generate image
            const theme = determineTheme(verseText);
            await editGenerateImageWithVerse(theme);
        } catch (error) {
            console.error("Error fetching verse:", error);
        }
    });

    function determineTheme(text) {
        const lower = text.toLowerCase();
        if (lower.includes('love') || lower.includes('beloved')) return 'love';
        if (lower.includes('hope') || lower.includes('promise')) return 'hope';
        if (lower.includes('peace') || lower.includes('rest')) return 'peace';
        if (lower.includes('strength') || lower.includes('mighty')) return 'strength';
        if (lower.includes('joy') || lower.includes('rejoice')) return 'joy';
        return 'faith';
    }

    async function editGenerateImageWithVerse(theme) {
        const themeVariations = imageThemes[theme] || imageThemes['faith'];
        const timestamp = Date.now();
        const randomSeed = Math.floor(Math.random() * 1000000);
        const variationIndex = Math.floor((timestamp + randomSeed) % themeVariations.length);
        const selectedTheme = themeVariations[variationIndex];
        const orientation = ['landscape', 'nature', 'scenery'][Math.floor(Math.random() * 3)];
        const imageUrl = `https://source.unsplash.com/1600x900/?${selectedTheme},${orientation},inspirational&sig=${timestamp}-${randomSeed}`;

        editImageContainer.style.opacity = '0.5';
        editImageLoadAttempts = 0;

        return editLoadImageWithRetry(imageUrl);
    }

    async function editLoadImageWithRetry(imageUrl) {
        return new Promise((resolve) => {
            const img = new Image();
            img.crossOrigin = "anonymous";
            img.src = imageUrl;

            img.onload = () => {
                editImageContainer.style.backgroundImage = `url('${imageUrl}')`;
                editImageContainer.style.opacity = '1';
                editGenerateCanvasImage(img);
                resolve();
            };

            img.onerror = () => {
                editImageLoadAttempts++;
                if (editImageLoadAttempts < 3) {
                    const newTimestamp = Date.now() + editImageLoadAttempts;
                    const newUrl = imageUrl.replace(/sig=.*$/, `sig=${newTimestamp}-${Math.random()}`);
                    return editLoadImageWithRetry(newUrl);
                }
                resolve();
            };
        });
    }

    function editGenerateCanvasImage(backgroundImg) {
        editCtx.drawImage(backgroundImg, 0, 0, editCanvas.width, editCanvas.height);
        editCtx.fillStyle = 'rgba(0, 0, 0, 0.45)';
        editCtx.fillRect(0, 0, editCanvas.width, editCanvas.height);

        editCtx.fillStyle = 'white';
        editCtx.textAlign = 'center';
        editCtx.textBaseline = 'middle';
        editCtx.font = 'italic 48px Georgia, serif';

        const maxWidth = editCanvas.width * 0.8;
        const lineHeight = 70;
        const lines = editWrapText(editCtx, `"${editCurrentVerseText}"`, maxWidth);
        const totalHeight = lines.length * lineHeight;
        let startY = (editCanvas.height - totalHeight) / 2;

        lines.forEach((line, index) => {
            editCtx.fillText(line, editCanvas.width / 2, startY + (index * lineHeight));
        });

        editCtx.font = 'bold 36px Georgia, serif';
        editCtx.fillText(editCurrentVerseRef, editCanvas.width / 2, startY + totalHeight + 60);

        const imageData = editCanvas.toDataURL('image/jpeg', 0.9);
        document.getElementById('edit-verse-image-data').value = imageData;
    }

    function editWrapText(context, text, maxWidth) {
        const words = text.split(' ');
        const lines = [];
        let currentLine = words[0];

        for (let i = 1; i < words.length; i++) {
            const word = words[i];
            const width = context.measureText(currentLine + " " + word).width;
            if (width < maxWidth) {
                currentLine += " " + word;
            } else {
                lines.push(currentLine);
                currentLine = word;
            }
        }
        lines.push(currentLine);
        return lines;
    }

    // Edit modal - Image source toggle handlers
    editAutoImageSource.addEventListener('change', () => {
        if (editAutoImageSource.checked) {
            editIsManualMode = false;
            editAutoGenerateContainer.style.display = 'block';
            editManualUploadContainer.style.display = 'none';
            editManualImageInput.value = '';
            editUseUploadedBtn.style.display = 'none';
            editUploadedImageFile = null;
        }
    });

    editManualImageSource.addEventListener('change', () => {
        if (editManualImageSource.checked) {
            editIsManualMode = true;
            editAutoGenerateContainer.style.display = 'none';
            editManualUploadContainer.style.display = 'block';
            // Clear fields when switching to manual
            editTitleInput.value = '';
            editScriptureArea.value = '';
            editMessageArea.value = '';
            editReflectionArea.value = '';
            editAuthorInput.value = '';
            editFeaturedCheck.checked = false;
            editCurrentVerseText = '';
            editCurrentVerseRef = '';
            editVerseTextEl.textContent = 'Upload an image and enter scripture above';
            editVerseRefEl.textContent = '';
            editImageContainer.style.backgroundImage = 'none';
            document.getElementById('edit-verse-image-data').value = '';
        }
    });

    // Edit modal - Manual image upload handler
    editManualImageInput.addEventListener('change', (e) => {
        const file = e.target.files[0];
        if (file) {
            if (!file.type.startsWith('image/')) {
                alert('Please select a valid image file.');
                editManualImageInput.value = '';
                return;
            }

            if (file.size > 10 * 1024 * 1024) {
                alert('Image file is too large. Please select an image smaller than 10MB.');
                editManualImageInput.value = '';
                return;
            }

            editUploadedImageFile = file;

            const reader = new FileReader();
            reader.onload = (event) => {
                const previewUrl = event.target.result;
                editImageContainer.style.backgroundImage = `url('${previewUrl}')`;
                editImageContainer.style.opacity = '0.5';
                editUseUploadedBtn.style.display = 'inline-block';

                if (editCurrentVerseText) {
                    editVerseTextEl.textContent = `"${editCurrentVerseText}"`;
                    editVerseRefEl.textContent = editCurrentVerseRef;
                } else {
                    editVerseTextEl.textContent = 'Enter scripture above';
                    editVerseRefEl.textContent = '';
                }
            };
            reader.readAsDataURL(file);
        }
    });

    // Edit modal - Use uploaded image button
    editUseUploadedBtn.addEventListener('click', () => {
        if (!editUploadedImageFile) {
            alert('Please upload an image first.');
            return;
        }

        if (!editCurrentVerseText) {
            alert('Please enter scripture text first.');
            return;
        }

        const reader = new FileReader();
        reader.onload = (event) => {
            const img = new Image();
            img.onload = () => {
                editGenerateCanvasImageFromUpload(img);
                editImageContainer.style.opacity = '1';
                editUseUploadedBtn.innerHTML = '<i class="fas fa-check me-1"></i> Image Ready ✓';
                editUseUploadedBtn.classList.remove('btn-success');
                editUseUploadedBtn.classList.add('btn-primary');
            };
            img.src = event.target.result;
        };
        reader.readAsDataURL(editUploadedImageFile);
    });

    function editGenerateCanvasImageFromUpload(backgroundImg) {
        editCtx.clearRect(0, 0, editCanvas.width, editCanvas.height);

        const imgAspect = backgroundImg.width / backgroundImg.height;
        const canvasAspect = editCanvas.width / editCanvas.height;

        let drawWidth = editCanvas.width;
        let drawHeight = editCanvas.height;
        let drawX = 0;
        let drawY = 0;

        if (imgAspect > canvasAspect) {
            drawHeight = editCanvas.height;
            drawWidth = drawHeight * imgAspect;
            drawX = (editCanvas.width - drawWidth) / 2;
        } else {
            drawWidth = editCanvas.width;
            drawHeight = drawWidth / imgAspect;
            drawY = (editCanvas.height - drawHeight) / 2;
        }

        editCtx.drawImage(backgroundImg, drawX, drawY, drawWidth, drawHeight);
        editCtx.fillStyle = 'rgba(0, 0, 0, 0.45)';
        editCtx.fillRect(0, 0, editCanvas.width, editCanvas.height);

        editCtx.fillStyle = 'white';
        editCtx.textAlign = 'center';
        editCtx.textBaseline = 'middle';
        editCtx.font = 'italic 48px Georgia, serif';

        const maxWidth = editCanvas.width * 0.8;
        const lineHeight = 70;
        const lines = editWrapText(editCtx, `"${editCurrentVerseText}"`, maxWidth);
        const totalHeight = lines.length * lineHeight;
        let startY = (editCanvas.height - totalHeight) / 2;

        lines.forEach((line, index) => {
            editCtx.fillText(line, editCanvas.width / 2, startY + (index * lineHeight));
        });

        editCtx.font = 'bold 36px Georgia, serif';
        editCtx.fillText(editCurrentVerseRef, editCanvas.width / 2, startY + totalHeight + 60);

        const imageData = editCanvas.toDataURL('image/jpeg', 0.9);
        document.getElementById('edit-verse-image-data').value = imageData;
    }

    // Edit modal - Update verse text when scripture is manually entered
    editScriptureArea.addEventListener('input', () => {
        const scriptureValue = editScriptureArea.value.trim();
        if (scriptureValue && editIsManualMode) {
            const match = scriptureValue.match(/["'](.+?)["']\s*[—–-]\s*(.+)/i);
            if (match) {
                editCurrentVerseText = match[1];
                editCurrentVerseRef = match[2];
                editVerseTextEl.textContent = `"${editCurrentVerseText}"`;
                editVerseRefEl.textContent = editCurrentVerseRef;
            } else {
                const parts = scriptureValue.split(/[—–-]/);
                if (parts.length >= 2) {
                    editCurrentVerseText = parts[0].replace(/["']/g, '').trim();
                    editCurrentVerseRef = parts.slice(1).join('—').trim();
                    editVerseTextEl.textContent = `"${editCurrentVerseText}"`;
                    editVerseRefEl.textContent = editCurrentVerseRef;
                } else {
                    editCurrentVerseText = scriptureValue.replace(/["']/g, '').trim();
                    editVerseTextEl.textContent = `"${editCurrentVerseText}"`;
                    editVerseRefEl.textContent = '';
                }
            }

            if (editUploadedImageFile && editCurrentVerseText) {
                const reader = new FileReader();
                reader.onload = (event) => {
                    const img = new Image();
                    img.onload = () => {
                        editGenerateCanvasImageFromUpload(img);
                    };
                    img.src = event.target.result;
                };
                reader.readAsDataURL(editUploadedImageFile);
            }
        }
    });

    // Edit modal - Form submission
    editForm.addEventListener('submit', async (e) => {
        e.preventDefault();

        const imageData = document.getElementById('edit-verse-image-data').value;

        editSubmitBtn.disabled = true;
        editSubmitSpinner.classList.remove('d-none');

        if (!imageData) {
            if (editIsManualMode) {
                alert('Please upload an image and click "Use This Image" button, or switch to Auto Generate mode.');
            } else {
                alert('Please wait for the image to generate');
            }
            editSubmitBtn.disabled = false;
            editSubmitSpinner.classList.add('d-none');
            return;
        }

        if (!editCurrentVerseText || !editScriptureArea.value.trim()) {
            alert('Please enter scripture text.');
            editSubmitBtn.disabled = false;
            editSubmitSpinner.classList.add('d-none');
            return;
        }

        editForm.submit();
    });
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