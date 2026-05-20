@extends('layouts.web.master')
@php
    $meta = App\Models\SiteSeo::where('page','faq')->first();
@endphp 
@section('title', $meta->title)
@section('metatag')
<meta name="title" content="{{ $meta->title }} | Dhaka Fiber Net Ltd.">
<meta name="description" content="{{ $meta->description }}">
<meta name="keywords" content="{{ $meta->keywords }}" />

<!-- Open Graph general (Facebook, Pinterest & Google+) -->
<meta property="og:title" content="{{ $meta->title }} | Dhaka Fiber Net Ltd.">
<meta property="og:description" content="{{ $meta->description }}">
<meta property="og:image" content="{{ asset('assets/images/seo/'.$meta->image ) }}">

<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:site_name" content="Dhaka Fiber Net Ltd">
<meta property="og:locale" content="bd"> 
<meta property="og:type" content="internet service provider">
<!-- Schema.org for Google -->
<meta itemprop="title" content="{{ $meta->title }} | Dhaka Fiber Net Ltd.">
<meta itemprop="description" content="{{ $meta->description }}">
<meta itemprop="image" content="{{ asset('assets/images/seo/' .$meta->image) }}">

<!-- Twitter -->
<meta name="twitter:card" content="{{ $meta->title }} | Dhaka Fiber Net Ltd.">
<meta name="twitter:title" content="{{ $meta->title }} | Dhaka Fiber Net Ltd.">
<meta name="twitter:description" content="{{ $meta->description }}">
<meta name="twitter:site" content="{{ url()->current() }}">
<meta name="twitter:creator" content="@dfnbd.net">
<meta name="twitter:image:src" content="{{ asset('assets/images/seo/' .$meta->image) }}">
<!-- Twitter - Product (e-commerce) -->

@endsection
@section('style')

<style>
/* Category Filter Styles */
.faq-category-filter {
    margin-bottom: 40px;
    padding-bottom: 20px;
    border-bottom: 1px solid #eee;
}

.filter-title {
    font-size: 18px;
    font-weight: 600;
    color: var(--thm-black);
    margin-bottom: 15px;
}

.category-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.category-tag {
    display: inline-block;
    padding: 8px 20px;
    background: #f5f5f5;
    color: var(--thm-black);
    border-radius: 30px;
    font-size: 14px;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.3s ease;
}

.category-tag:hover {
    background: var(--thm-base-light);
    color: #1E3A24;
}

.category-tag.active {
    background: var(--thm-base);
    color: #1E3A24;
}

/* Question Category Label */
.question-category {
    display: inline-block;
    margin-left: 10px;
    padding: 2px 10px;
    background: rgba(0,0,0,0.05);
    border-radius: 10px;
    font-size: 12px;
    color: var(--thm-base);
    font-weight: 500;
}

/* Responsive Adjustments */
@media (max-width: 991px) {
    .faq-category-filter {
        margin-bottom: 30px;
    }
    
    .category-tags {
        gap: 8px;
    }
    
    .category-tag {
        padding: 6px 15px;
        font-size: 13px;
    }
}

@media (max-width: 767px) {
    .faq-category-filter {
        margin-bottom: 25px;
    }
    
    .filter-title {
        font-size: 16px;
    }
    
    .category-tags {
        gap: 6px;
    }
    
    .category-tag {
        padding: 5px 12px;
        font-size: 12px;
    }
    
    .question-category {
        display: block;
        margin-left: 0;
        margin-top: 5px;
    }
}
</style>
@endsection
@section('content')
<section class="page-header">
    <div class="page-header__bg"></div>
    <div class="page-header__layer"></div>
    <!-- /.page-header__bg -->
    <div class="container">
        <h2 class="page-header__title bw-split-in-left">FAQ</h2><!-- /.page-title -->
        <ul class="ienet-breadcrumb list-unstyled">
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><span>Faq</span></li>
        </ul><!-- /.thm-breadcrumb list-unstyled -->
    </div><!-- /.container -->
</section><!-- /.page-header -->

<section class="faq-page-search">
    <div class="container">
        <h3 class="faq-page-search__title">Search Your <span>Questions</span><br> Queries here</h3><!-- /.faq-page-search__title -->
        <form action="#" class="faq-page-search__form">
            <input type="text" id="error-search" placeholder="Search Here" />
            <button type="submit" class="faq-page-search__form__btn" aria-label="search submit">
                <i class="icon-search"></i>
            </button>
        </form><!-- /.faq-page-search__form -->
        <div id="search-results" class="search-results"></div> <!-- Add this line -->
    </div><!-- /.container -->
</section><!-- /.faq-page-search -->

<section class="faq-one faq-one--page">
    <div class="faq-one__bg" style="background-image: url(assets/images/shapes/faq-bg-3.png);"></div>
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="faq-one__content">
                    <div class="faq-category-filter">
                        <div class="filter-title">Filter by:</div>
                        <div class="category-tags">
                            <a href="#" class="category-tag active" data-category="all">All Questions</a>
                            @foreach($categories as $category)
                            <a href="#" class="category-tag" data-category="{{ $category->id }}">
                                {{ $category->name }}
                            </a>
                            @endforeach
                        </div>
                    </div>
                </div><!-- /.faq-one__contact -->
            </div><!-- /.col-lg-6 -->
            <div class="col-lg-12">
                <div class="faq-one__accordion ienet-accrodion" data-grp-name="ienet-accrodion" id="faq-accordion">
                    @foreach($questions as $data)
                    <div class="accrodion" data-category="{{ $data->category_id }}">
                        <div class="accrodion-title">
                            <h4>
                                <span class="accrodion-title__icon"></span>
                                {{ $data->question }}
                            </h4>
                        </div>
                        <div class="accrodion-content">
                            <div class="inner">
                                <p>{!! $data->answer !!}</p>
                            </div>
                        </div>
                    </div>
                    @endforeach   
                    
                    
                </div>
            </div><!-- /.col-lg-6 -->
        </div><!-- /.row -->
    </div><!-- /.container -->
</section><!-- /.faq-one -->

@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('#error-search').on('input', function() {
            var query = $(this).val();
            if (query.length >= 3) { // Only search if the input has 3 or more characters
                $.ajax({
                    url: '{{ route("search.faq") }}',
                    type: 'GET',
                    data: { query: query },
                    success: function(response) {
                        $('#search-results').html(response);
                    },
                    error: function(xhr) {
                        console.log(xhr.responseText);
                    }
                });
            } else {
                $('#search-results').html(''); // Clear results if the input is less than 3 characters
            }
        });
    });
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Category filter functionality
    const categoryTags = document.querySelectorAll('.category-tag');
    const allQuestions = document.querySelectorAll('.accrodion');
    
    // Function to filter questions by category
    function filterQuestions(categoryId) {
        allQuestions.forEach(question => {
            if (categoryId === 'all' || question.getAttribute('data-category') === categoryId) {
                question.style.display = 'block';
            } else {
                question.style.display = 'none';
            }
        });
    }
    
    // Add click event to category tags
    categoryTags.forEach(tag => {
        tag.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Update active state
            categoryTags.forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            
            // Filter questions
            const categoryId = this.getAttribute('data-category');
            filterQuestions(categoryId);
        });
    });
    
    // Search functionality
    const searchForm = document.querySelector('.faq-page-search__form');
    const searchInput = document.getElementById('faq-search-input');
    
    searchForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const searchTerm = searchInput.value.toLowerCase().trim();
        
        if (searchTerm === '') {
            // If search is empty, show all questions in current category
            const activeCategory = document.querySelector('.category-tag.active').getAttribute('data-category');
            filterQuestions(activeCategory);
            return;
        }
        
        allQuestions.forEach(question => {
            const questionText = question.querySelector('.accrodion-title h4').textContent.toLowerCase();
            const answerText = question.querySelector('.accrodion-content').textContent.toLowerCase();
            
            if (questionText.includes(searchTerm) || answerText.includes(searchTerm)) {
                question.style.display = 'block';
            } else {
                question.style.display = 'none';
            }
        });
    });
    
    // Clear search when clicking on a category
    // categoryTags.forEach(tag => {
    //     tag.addEventListener('click', function() {
    //         searchInput.value = '';
    //     });
    // });
});
</script>

@endsection