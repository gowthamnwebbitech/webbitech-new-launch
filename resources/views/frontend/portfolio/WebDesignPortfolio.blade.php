@extends('layouts.front')
@section('title', 'Web Design Portfolios')
@section('description', '')
@section('keyword', '')

@section('og_content')

@endsection

@section('content')

<section class="common-wrapper pb-7 pt-7">
   <div class="container">
      <div class="common-heading text-center">
         <span>WEBBITECH</span>
         <h1>WEB FOLIO</h1>
      </div>
   </div>
</section>
<section class="padd-both-50 tp-demo-area tp-demo-bg black-bg-2 p-relative z-index-1 tp-demo-text-trigger">
   <div class="container">
      <ul class="pagli-unorder" data-current-page="1" aria-live="polite" id="paginated-list">
        @if(count($logo_design))
        @foreach($logo_design as $key => $value)
         <li class="pag-wi-50">
            <div class="tp-demo-item p-relative mb-65 text-center">
               <a href="{{ $value->link }}" class="tp-show-demo-btn" data-theme="tp-theme-dark" target="_blank">
                  <div class="tp-demo-thumb transition-1" data-background="{{ url('/') }}/public/banner_image/{{ $value->image }}"></div>
               </a>
               <div class="tp-demo-title-sm-wrap">
                  <h4 class="tp-demo-title-sm"><a href="{{ $value->link }}" class="tp-show-demo-btn" data-theme="tp-theme-dark" target="_blank">{{ $value->client_name }}</a></h4>
               </div>
            </div>
         </li>
        @endforeach
        @endif
        
      </ul>
      <nav class="pagination-container">
         <button class="pagination-button" id="prev-button" aria-label="Previous page" title="Previous page">
         &lt;
         </button>
         <div id="pagination-numbers"></div>
         <button class="pagination-button" id="next-button" aria-label="Next page" title="Next page">
         &gt;
         </button>
      </nav>
   </div>
</section>

@section('script')
<script>
const paginationNumbers = document.getElementById("pagination-numbers");
const paginatedList = document.getElementById("paginated-list");
const listItems = paginatedList.querySelectorAll("li");
const nextButton = document.getElementById("next-button");
const prevButton = document.getElementById("prev-button");

const paginationLimit = 20;
const pageCount = Math.ceil(listItems.length / paginationLimit);
let currentPage = 1;

const disableButton = (button) => {
button.classList.add("disabled");
button.setAttribute("disabled", true);
};

const enableButton = (button) => {
button.classList.remove("disabled");
button.removeAttribute("disabled");
};

const handlePageButtonsStatus = () => {
if (currentPage === 1) {
disableButton(prevButton);
} else {
enableButton(prevButton);
}

if (pageCount === currentPage) {
disableButton(nextButton);
} else {
enableButton(nextButton);
}
};

const handleActivePageNumber = () => {
document.querySelectorAll(".pagination-number").forEach((button) => {
button.classList.remove("active");
const pageIndex = Number(button.getAttribute("page-index"));
if (pageIndex == currentPage) {
button.classList.add("active");
}
});
};

const appendPageNumber = (index) => {
const pageNumber = document.createElement("button");
pageNumber.className = "pagination-number";
pageNumber.innerHTML = index;
pageNumber.setAttribute("page-index", index);
pageNumber.setAttribute("aria-label", "Page " + index);

paginationNumbers.appendChild(pageNumber);
};

const getPaginationNumbers = () => {
for (let i = 1; i <= pageCount; i++) {
appendPageNumber(i);
}
};

const setCurrentPage = (pageNum) => {
currentPage = pageNum;

handleActivePageNumber();
handlePageButtonsStatus();

const prevRange = (pageNum - 1) * paginationLimit;
const currRange = pageNum * paginationLimit;

listItems.forEach((item, index) => {
item.classList.add("hiddenss");
if (index >= prevRange && index < currRange) {
item.classList.remove("hiddenss");
}
});
window.scrollTo({
  top: 0,
  behavior: "smooth"
});
};

window.addEventListener("load", () => {
getPaginationNumbers();
setCurrentPage(1);

prevButton.addEventListener("click", () => {
setCurrentPage(currentPage - 1);
});

nextButton.addEventListener("click", () => {
setCurrentPage(currentPage + 1);
});

document.querySelectorAll(".pagination-number").forEach((button) => {
const pageIndex = Number(button.getAttribute("page-index"));

if (pageIndex) {
button.addEventListener("click", () => {
setCurrentPage(pageIndex);
});
}
});
});

</script>

<script type="text/javascript">
    $("[data-background").each(function () {
        $(this).css("background-image", "url( " + $(this).attr("data-background") + "  )");
    });

    $("[data-width]").each(function () {
        $(this).css("width", $(this).attr("data-width"));
    });

    $("[data-bg-color]").each(function () {
        $(this).css("background-color", $(this).attr("data-bg-color"));
    });

    $("[data-text-color]").each(function () {
        $(this).css("color", $(this).attr("data-text-color"));
    });
</script>
@endsection

@endsection