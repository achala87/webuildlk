@extends('admin.layout')

@php
    $editing = $article->exists;
    $categories = $editing ? (json_decode((string) $article->category, true) ?: []) : [];
@endphp

@section('title', $editing ? 'Edit article' : 'Create article')

@push('head')
    <script src="https://cdn.tiny.cloud/1/xy51ld1w3bnqn30o6d3z1h2daqiqjr13yf62nbkoz8y2zx09/tinymce/5/tinymce.min.js" referrerpolicy="origin"></script>
@endpush

@section('content')
<div class="card">
    <div class="card-header p-0">
        <h3 class="card-title px-4 pt-4">{{ $editing ? 'Edit article' : 'Create article' }}</h3>
        <div class="px-2 mt-2">
            <ul class="breadcrumb mt-3 py-3 px-4 rounded" style="background-color: #e9ecef!important;">
                <li class="breadcrumb-item"><a href="{{ route('admin.home') }}" class="text-decoration-none">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.articles.index') }}" class="text-decoration-none">Articles</a></li>
                <li class="breadcrumb-item active">{{ $editing ? 'Edit' : 'Create' }}</li>
            </ul>
        </div>
    </div>

    <form id="article-form" method="post" enctype="multipart/form-data" autocomplete="off"
          action="{{ $editing ? route('admin.articles.update', $article) : route('admin.articles.store') }}">
        @csrf
        @if ($editing)
            @method('PUT')
        @endif

        <div class="card-body">
            <div class="admin-field">
                <label for="title">Title</label>
                <input type="text" name="title" id="title" maxlength="160" required
                       class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $article->title) }}">
                @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="admin-field">
                <label for="acontent">Content</label>
                <textarea name="acontent" id="acontent" rows="12">{{ old('acontent', $article->acontent) }}</textarea>
                @error('acontent') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="admin-field">
                <label for="image">Image</label>
                <input type="file" name="image" id="image" accept="image/*"
                       class="form-control-file @error('image') is-invalid @enderror">
                @if ($editing && $article->image && $article->image !== '0')
                    <div class="mt-2">
                        <a href="/storage/{{ $article->image }}" target="_blank"><img width="200" class="img-fluid shadow" src="/storage/{{ $article->image }}" alt="Current image"></a>
                        <div class="text-muted small mt-1">Upload a new file to replace the current image.</div>
                    </div>
                @endif
                @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="admin-field">
                <label for="seo_description">Search engine description</label>
                <input type="text" name="seo_description" id="seo_description" maxlength="250"
                       class="form-control @error('seo_description') is-invalid @enderror"
                       value="{{ old('seo_description', $article->seo_description) }}">
                @error('seo_description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="admin-field">
                <label for="seo_keywords">Search engine keywords</label>
                <input type="text" name="seo_keywords" id="seo_keywords" class="tagsinput"
                       value="{{ old('seo_keywords', $article->seo_keywords) }}">
                @error('seo_keywords') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="admin-field">
                <label for="category">Category</label>
                <input type="text" name="category" id="category" class="tagsinput"
                       value="{{ old('category', implode(',', $categories)) }}">
                @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="admin-field">
                <label for="slug">Article URL</label>
                <input type="text" name="slug" id="slug" class="form-control @error('slug') is-invalid @enderror"
                       value="{{ old('slug', $article->slug) }}" onchange="this.value = slugify(this.value)">
                @error('slug') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="admin-field">
                <label for="language">Article language</label>
                @php $language = old('language', $article->language ?? 'en'); @endphp
                <select name="language" id="language" class="form-control" style="max-width: 240px;">
                    <option value="en" @selected($language === 'en')>English</option>
                    <option value="si" @selected($language === 'si')>Sinhala</option>
                    <option value="tm" @selected($language === 'tm')>Tamil</option>
                </select>
                @error('language') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-info ml-4">{{ $editing ? 'Update' : 'Create' }}</button>
            <a href="{{ route('admin.articles.index') }}" class="btn btn-default float-left">Cancel</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    tinymce.init({
        selector: '#acontent',
        height: 500,
        plugins: 'preview casechange image formatpainter linkchecker autolink lists checklist media mediaembed pageembed permanentpen powerpaste table advtable tinymcespellchecker',
        toolbar: 'a11ycheck addcomment showcomments image casechange checklist code formatpainter pageembed permanentpen table',
        toolbar_mode: 'floating',
        tinycomments_mode: 'embedded',
        tinycomments_author: 'BuildLK',
        images_upload_handler: function (blobInfo, success, failure) {
            var xhr = new XMLHttpRequest();
            xhr.withCredentials = false;
            xhr.open('POST', '{{ route('upload-image') }}');
            xhr.setRequestHeader('X-CSRF-Token', '{{ csrf_token() }}');
            xhr.onload = function () {
                if (xhr.status !== 200) {
                    failure('HTTP Error: ' + xhr.status);
                    return;
                }
                var json = JSON.parse(xhr.responseText);
                if (!json || typeof json.location !== 'string') {
                    failure('Invalid JSON: ' + xhr.responseText);
                    return;
                }
                success(json.location);
            };
            var formData = new FormData();
            formData.append('file', blobInfo.blob(), blobInfo.filename());
            xhr.send(formData);
        },
    });

    // Copy the editor's HTML into the textarea before the form posts.
    document.getElementById('article-form').addEventListener('submit', function () {
        if (window.tinymce) { tinymce.triggerSave(); }
    });

    $(function () {
        $('#category').tagsInput({
            interactive: true,
            placeholder: 'Add up to 2 categories - use , to separate',
            minChars: 3,
            maxChars: 60,
            limit: 2,
            width: 'auto',
            height: 'auto',
            hide: true,
            delimiter: [',', ';'],
            autocomplete: {
                source: [
                    'Politics', 'War', 'Reconcilliation', 'Peace', 'Economy', 'Environment', 'Corruption', 'Legal Reform',
                    'National Policy', 'Governance', 'Military', 'Police', 'Law and Order', 'Law', 'History',
                    'Art and Culture', 'Music', 'Entertainment', 'buildLK', 'RTI'
                ]
            },
            unique: true,
            removeWithBackspace: true,
        });

        $('#seo_keywords').tagsInput({
            interactive: true,
            placeholder: 'Add up to 10 search engine keywords - use , to separate',
            minChars: 3,
            maxChars: 60,
            limit: 10,
            validationPattern: new RegExp('^[a-zA-Z]+$'),
            width: 'auto',
            height: 'auto',
            hide: true,
            delimiter: [',', ';'],
            unique: true,
            removeWithBackspace: true,
        });
    });

    // Turn the article URL into a clean slug.
    function slugify(str) {
        str = str.replace(/^\s+|\s+$/g, '').toLowerCase();
        var from = "ÁÄÂÀÃÅČÇĆĎÉĚËÈÊẼĔȆÍÌÎÏŇÑÓÖÒÔÕØŘŔŠŤÚŮÜÙÛÝŸŽáäâàãåčçćďéěëèêẽĕȇíìîïňñóöòôõøðřŕšťúůüùûýÿžþÞĐđßÆa·/_,:;";
        var to   = "AAAAAACCCDEEEEEEEEIIIINNOOOOOORRSTUUUUUYYZaaaaaacccdeeeeeeeeiiiinnooooooorrstuuuuuyyzbBDdBAa------";
        for (var i = 0, l = from.length; i < l; i++) {
            str = str.replace(new RegExp(from.charAt(i), 'g'), to.charAt(i));
        }
        return str.replace(/[^a-z0-9 -]/g, '').replace(/\s+/g, '-').replace(/-+/g, '-');
    }
</script>
@endpush
