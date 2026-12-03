<ul class="navbar-nav">

    @foreach (main_category() as $category)
        <li class="nav-item @if (sub_category($category->id)->count()>0) has-child @endif c-1">
            <a class="nav-link" href="{{ route('category',$category->slug) }}">{{ $category->name }}</a>
            {{-- second cateogry-------- --}}
            @if (sub_category($category->id)->count()>0)
                <ul class="drop-down drop-menu-1">
                    @foreach (sub_category($category->id) as $category)
                        <li class="nav-item @if (sub_category($category->id)->count()>0) has-child @endif">
                            <a class="nav-link" href="{{ route('category',$category->slug) }}">{{ $category->name }}</a>
                            {{-- third category---------- --}}
                            @if (sub_category($category->id)->count()>0)
                                <ul class="drop-down @if (sub_category($category->id)->count()>0) drop-menu-2 @endif">
                                    @foreach (sub_category($category->id) as $category)
                                        <li class="nav-item"><a class="nav-link" href="{{ route('category',$category->slug) }}">{{ $category->name }}</a></li>
                                    @endforeach
                                </ul>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @endif
            
        </li>
    @endforeach
</ul>