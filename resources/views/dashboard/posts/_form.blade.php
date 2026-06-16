<x-slot:head-scripts>
    <script src="https://cdn.tiny.cloud/1/kizh28rc1pthrgkfdtn37vwmdfhbz1w5e3700s7ln08olrtq/tinymce/8/tinymce.min.js"
        referrerpolicy="origin" crossorigin="anonymous"></script>


</x-slot:head-scripts>
<form action="{{ $action ?? route('dashboard.posts.store') }}" method="POST" class="flex-1 flex flex-col gap-12"
    enctype="multipart/form-data">
    @csrf
    @method($method ?? 'POST')


    <main class="pt-24 pb-32 flex flex-col md:flex-row max-w-container-max mx-auto px-gutter gap-12">
        <!-- Editor Canvas -->
        <div class="flex-1 max-w-article-max mx-auto w-full distraction-free-focus">
            <div class="editor-container">
                @if ($errors->any())
                    <div class="text-red-800 mb-4 border border-red-900 bg-red-300">
                        <ul>
                            @foreach ($errors->all() as $message)
                                <li>{{ $message }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Title Field -->
                <input type="text" name="title" value="{{ old('title', $post->title) }}"
                    class="w-full bg-transparent border-none focus:ring-0 font-display-lg text-display-lg resize-none placeholder:text-surface-variant text-on-surface mb-8 overflow-hidden"
                    placeholder="Enter your title...">
                @error('title')
                    <p class="text-red-800">{{ $message }}</p>
                @enderror

                {{--
                <!-- Floating Toolbar (Contextual) -->
                <div class="sticky top-20 z-40 flex justify-center mb-12">
                    <div
                        class="bg-inverse-surface text-inverse-on-surface px-2 py-1.5 rounded-xl shadow-xl flex items-center gap-1 border border-outline/20">
                        <button class="p-2 hover:bg-white/10 rounded-lg transition-colors" title="Bold">
                            <span class="material-symbols-outlined">format_bold</span>
                        </button>
                        <button class="p-2 hover:bg-white/10 rounded-lg transition-colors" title="Italic">
                            <span class="material-symbols-outlined">format_italic</span>
                        </button>
                        <div class="w-px h-6 bg-white/10 mx-1"></div>
                        <button class="p-2 hover:bg-white/10 rounded-lg transition-colors" title="Heading 1">
                            <span class="material-symbols-outlined">format_h1</span>
                        </button>
                        <button class="p-2 hover:bg-white/10 rounded-lg transition-colors" title="Heading 2">
                            <span class="material-symbols-outlined">format_h2</span>
                        </button>
                        <div class="w-px h-6 bg-white/10 mx-1"></div>
                        <button class="p-2 hover:bg-white/10 rounded-lg transition-colors" title="Quote">
                            <span class="material-symbols-outlined">format_quote</span>
                        </button>
                        <button class="p-2 hover:bg-white/10 rounded-lg transition-colors" title="Link">
                            <span class="material-symbols-outlined">link</span>
                        </button>
                        <div class="w-px h-6 bg-white/10 mx-1"></div>
                        <button class="p-2 hover:bg-white/10 rounded-lg transition-colors" title="Image">
                            <span class="material-symbols-outlined">image</span>
                        </button>
                    </div>
                </div>

                <!-- Main Content Editor -->
                <div class="w-full min-h-[614px] bg-transparent border-none focus:outline-none font-body-lg text-body-lg text-on-surface leading-relaxed placeholder:text-surface-variant"
                    contenteditable="true" data-placeholder="Type your story...">
                    <p class="mb-6">It began as a simple thought—a flicker of ink on a pristine digital canvas.
                        The rhythm of the keys creates a cadence, a quiet symphony of creation that exists only
                        between the writer and the paper.</p>
                    <p class="mb-6">In this space, distraction falls away. The borders of the interface recede,
                        leaving only the words. We prioritize clarity above all else, ensuring that every sentence
                        has room to breathe and every idea has the weight it deserves.</p>
                </div>
                --}}
                <textarea name="content" id="content"
                    class="w-full h-[200px] bg-transparent border-none focus:ring-0 font-body-lg text-body-lg text-on-surface leading-relaxed placeholder:text-surface-variant resize-none "
                    oninput='this.style.height = "";this.style.height = this.scrollHeight + "px"' placeholder="Type your story..."
                    rows="9">{{ old('content', $post->content) }}</textarea>
                @error('content')
                    <p class="text-red-800 text-sm">{{ $message }}</p>
                @enderror

            </div>

            <section>
                <h3 class="font-ui-label text-ui-label text-on-surface mb-4 uppercase tracking-wider">Metadata</h3>
                <div>

                    <label class="block mb-2 font-metadata text-metadata text-secondary " for="meta_title">Meta
                        Title</label>
                    <input name="meta[title]" id="meta_title"
                        value="{{ old('meta.title', $post->meta['title'] ?? '') }}"
                        class="w-full bg-white border border-outline-variant rounded-lg px-4 py-2 font-metadata text-metadata focus:ring-1 focus:ring-primary focus:border-primary transition-all"
                        placeholder="Enter a title for the meta tag..." type="text" />
                    @error('meta.title')
                            <p class="text-red-800 text-sm">{{ $message }}</p>
                    @enderror

                    <label class="block mb-2 font-metadata text-metadata text-secondary" for="meta_description">Meta
                        Description</label>
                    <textarea name="meta[description]" id="meta_description"
                        class="w-full bg-white border border-outline-variant rounded-lg px-4 py-4 font-metadata text-metadata focus:ring-1 focus:ring-primary focus:border-primary transition-all resize-none"
                        rows="3" placeholder="A brief summary of your post for SEO purposes...">{{ old('meta.description', $post->meta['description'] ?? '') }}</textarea>
                    @error('meta.description')
                            <p class="text-red-800 text-sm">{{ $message }}</p>
                    @enderror

                    <label class="block mb-2 font-metadata text-metadata text-secondary" for="meta_keywords">Meta
                        Keywords</label>
                    <input name="meta[keywords]" id="meta_keywords"
                        value="{{ old('meta.keywords', $post->meta['keywords'] ?? '') }}"
                        class="w-full bg-white border border-outline-variant rounded-lg px-6 py-2 mb-4 font-metadata text-metadata focus:ring-1 focus:ring-primary focus:border-primary transition-all"
                        placeholder="Comma-separated keywords for SEO..." type="text" />
                    @error('meta.keywords')
                            <p class="text-red-800 text-sm">{{ $message }}</p>
                    @enderror



                </div>
            </section>
            <button type="submit"
                class="bg-primary text-on-primary px-6 py-3 rounded-lg font-ui-button text-ui-button hover:opacity-90 active:scale-95 transition-all">
                Publish
            </button>
        </div>

        <!-- Sidebar: Publishing Settings -->
        <aside
            class="hidden lg:block w-80 shrink-0 h-fit sticky top-24 sidebar-overlay transition-opacity duration-500">
            <div class="space-y-8 border-l border-outline-variant pl-8">
                <!-- Cover Image -->
                <section>
                    <h3 class="font-ui-label text-ui-label text-on-surface mb-4 uppercase tracking-wider">Cover
                        Image</h3>
                    @if ($post->cover_image)
                        <img src="{{ asset('storage/' . $post->cover_image) }}" alt="Cover Image"
                            class="w-full h-full object-cover rounded-lg">
                    @endif
                    <input type="file" name="cover" accept="image/*"
                        class="w-full bg-white border border-outline-variant rounded-lg px-4 py-2 font-metadata text-metadata focus:ring-1 focus:ring-primary focus:border-primary transition-all" />
                    @error('cover')
                        @foreach ($errors->get('cover') as $message)
                            <p class="text-red-800 text-sm">{{ $message }}</p>
                        @endforeach
                    @enderror

                </section>

                <section>
                    <h3 class="font-ui-label text-ui-label text-on-surface mb-4 uppercase tracking-wider">Publish Time
                    </h3>
                    <div class="flex flex-wrap gap-2 mb-3">
                        <input type="datetime-local" name="published_at"
                            value="{{ old('published_at', optional($post->published_at)->format('Y-m-d\TH:i')) }}"
                            class="w-full bg-white border border-outline-variant rounded-lg px-4 py-2 font-metadata text-metadata focus:ring-1 focus:ring-primary focus:border-primary transition-all" />
                        @error('published_at')
                            @foreach ($errors->get('published_at') as $message)
                                <p class="text-red-800 text-sm">{{ $message }}</p>
                            @endforeach
                        @enderror
                    </div>

                </section>

                <!-- Tags -->
                <section>
                    <h3 class="font-ui-label text-ui-label text-on-surface mb-4 uppercase tracking-wider">Tags</h3>
                    <div class="flex flex-wrap gap-2 mb-3">
                        @foreach ($post->tags as $tag)
                            <span
                                class="bg-primary-fixed text-on-primary-fixed px-3 py-1 rounded-full font-metadata text-metadata flex items-center gap-1">
                                {{ $tag->name }}
                            </span>
                        @endforeach

                    </div>
                    <input name="tags" value="{{ old('tags', $post->tags->pluck('name')->implode(',')) }}"
                        class="w-full bg-white border border-outline-variant rounded-lg px-4 py-2 font-metadata text-metadata focus:ring-1 focus:ring-primary focus:border-primary transition-all"
                        placeholder="Add tag..." type="text" />
                </section>
                <!-- SEO Preview -->
                <section>
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="font-ui-label text-ui-label text-on-surface uppercase tracking-wider">SEO Preview
                        </h3>
                        <button class="text-primary font-metadata text-metadata hover:underline">Edit</button>
                    </div>
                    <div class="p-4 bg-white border border-outline-variant rounded-lg shadow-sm">
                        <div class="text-[#1a0dab] font-sans text-[18px] leading-tight mb-1 truncate">The Art of
                            Digital Quiet | Ink &amp; Paper</div>
                        <div class="text-[#006621] font-sans text-[14px] mb-1 truncate">inkandpaper.com/art-of-quiet
                        </div>
                        <p class="text-secondary font-sans text-[13px] line-clamp-2">Discover how a distraction-free
                            writing environment can transform your creative process and help you find your voice in
                            a noisy world...</p>
                    </div>
                </section>
                <!-- Visibility -->
                <section class="pt-4 border-t border-outline-variant">
                    <label class="flex items-center justify-between cursor-pointer group">
                        <span
                            class="font-ui-label text-ui-label text-secondary group-hover:text-on-surface transition-colors">Public
                            Post</span>
                        <div class="relative inline-flex items-center">
                            <input checked="" class="sr-only peer" type="checkbox" />
                            <div
                                class="w-11 h-6 bg-surface-container-highest peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary">
                            </div>
                        </div>
                    </label>
                </section>
            </div>
        </aside>

    </main>
</form>

<script>
    tinymce.init({
        selector: '#content',
        plugins: [
            // Core editing features
            'anchor', 'autolink', 'charmap', 'codesample', 'emoticons', 'link', 'lists', 'media',
            'searchreplace', 'table', 'visualblocks', 'wordcount',
            // Premium features
            'checklist', 'mediaembed', 'casechange', 'formatpainter', 'pageembed', 'a11ychecker',
            'tinymcespellchecker', 'permanentpen', 'powerpaste', 'advtable', 'advcode', 'advtemplate',
            'tinymceai', 'uploadcare', 'mentions', 'tinycomments', 'tableofcontents', 'footnotes',
            'mergetags', 'autocorrect', 'typography', 'inlinecss', 'markdown', 'importword', 'exportword',
            'exportpdf'
        ],
        toolbar: 'undo redo | tinymceai-chat tinymceai-quickactions tinymceai-review | blocks fontfamily fontsize | bold italic underline strikethrough | link media table mergetags | addcomment showcomments | spellcheckdialog a11ycheck typography uploadcare | align lineheight | checklist numlist bullist indent outdent | emoticons charmap | removeformat',
        tinycomments_mode: 'embedded',
        tinycomments_author: 'Author name',
        mergetags_list: [{
                value: 'First.Name',
                title: 'First Name'
            },
            {
                value: 'Email',
                title: 'Email'
            },
        ],
        tinymceai_token_provider: async () => {
            await fetch(
                `https://demo.api.tiny.cloud/1/kizh28rc1pthrgkfdtn37vwmdfhbz1w5e3700s7ln08olrtq/auth/random`, {
                    method: "POST",
                    credentials: "include"
                });
            return {
                token: await fetch(
                    `https://demo.api.tiny.cloud/1/kizh28rc1pthrgkfdtn37vwmdfhbz1w5e3700s7ln08olrtq/jwt/tinymceai`, {
                        credentials: "include"
                    }).then(r => r.text())
            };
        },
        uploadcare_public_key: '21bc8d28ce8b1b9b20ca',
    });
</script>
