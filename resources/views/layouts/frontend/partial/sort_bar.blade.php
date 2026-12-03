<div class="top-bar ws-box ff-sort-bar">
    <div class="ff-sort-bar-inner">
        <label class="page-heading mb-0">{{ $title }}</label>
        <form method="GET" class="ff-sort-form">
            <label for="sort-select" class="ff-sort-label">Sort By:</label>
            <select name="sort" id="sort-select" class="form-control form-control-sm ff-sort-select" onchange="this.form.submit()">
                <option value="" {{ request('sort') == '' ? 'selected' : '' }}>Default Sorting</option>
                <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Sort By Latest</option>
                <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Name: A - Z</option>
                <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>Name: Z - A</option>
            </select>
        </form>
    </div>
</div>
