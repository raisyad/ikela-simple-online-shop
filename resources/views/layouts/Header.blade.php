<header class="header_section">
    <div class="header_top">
        <div class="container-fluid">
            <div class="top_nav_container">
                <div class="contact_nav">
                    <a href="">
                        <i class="fa fa-phone" aria-hidden="true"></i>
                        <span>
                            @if (auth()->check())
                                {{ auth()->user()->no_hp }}
                            @else
                                Call : +01 123455678990
                            @endif
                        </span>
                    </a>
                    <a href="">
                        <i class="fa fa-envelope" aria-hidden="true"></i>
                        <span>
                            @if (auth()->check())
                                {{ auth()->user()->email }}
                            @else
                                Email : xxxx@gmail.com
                            @endif
                        </span>
                    </a>
                </div>
                <div class="user_option_box">
                    <a href="/myaccount" class="{{ request()->is('myaccount') ? 'text-warning' : '' }}">
                        <i class="fa fa-user" aria-hidden="true"></i>
                        <span>
                            @if (auth()->check())
                                {{ auth()->user()->name }}
                            @else
                                My Account
                            @endif
                        </span>
                    </a>
                    <a href="/cart" class="cart-link {{ request()->is('cart') ? 'text-warning' : '' }}">
                        <i class="fa fa-shopping-cart" aria-hidden="true"></i>
                        <span>
                            Cart
                        </span>
                    </a>
                    @if (auth()->check())
                        <a href="/logout" class="account-link">
                        @else
                            <a href="/login" class="account-link">
                    @endif
                    <i class="fa fa-sign-out" aria-hidden="true"></i>
                    <span>
                        LOG OUT
                    </span>
                    </a>
                </div>
            </div>

        </div>
    </div>
    <div class="header_bottom">
        <div class="container-fluid">
            <nav class="navbar navbar-expand-lg custom_nav-container ">
                <a class="navbar-brand" href="/">
                    <span>
                        IKELA
                    </span>
                </a>

                <button class="navbar-toggler" type="button" data-toggle="collapse"
                    data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span class=""> </span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav">
                        <li class="nav-item {{ request()->is('/') ? 'active' : '' }}">
                            <a class="nav-link" href="/">Home <span class="sr-only">(current)</span></a>
                        </li>
                        <li class="nav-item {{ request()->is('product') ? 'active' : '' }}">
                            <a class="nav-link" href="/product">Products</a>
                        </li>
                    </ul>                    
                </div>
            </nav>
        </div>
    </div>
</header>
