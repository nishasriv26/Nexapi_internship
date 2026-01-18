<!--**********************************
    Sidebar start
***********************************-->
<div class="dlabnav">
    <div class="dlabnav-scroll">
        <ul class="metismenu" id="menu">
            @if(Auth::user()->type === 'SA')
                <li>
                    <a href="{{ asset('/dashboard') }}" aria-expanded="false">
                        <i class="fa-solid fa-gauge" style="color: navy;"></i>
                        <span class="nav-text" style="color: navy;">Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="{{ asset('/superadmin/dashboard/Blog') }}" aria-expanded="false">
                        <i class="fa-solid fa-blog" style="color: navy;"></i>
                        <span class="nav-text" style="color: navy;">Blogs</span>
                    </a>
                </li>
                <li>
                    <a href="{{ asset('/superadmin/dashboard/gallery') }}" aria-expanded="false">
                        <i class="fa-solid fa-image" style="color: navy;"></i>
                        <span class="nav-text" style="color: navy;">Gallery</span>
                    </a>
                </li>
                <li>
                    <a href="{{ url('superadmin/dashboard/video') }}" aria-expanded="false">
                        <i class="fa-solid fa-video" style="color: navy;"></i>
                        <span class="nav-text" style="color: navy;">Video</span>
                    </a>
                </li>
            @elseif(Auth::user()->type === 'A')
                <li>
                    <a href="{{ asset('/dashboard') }}" aria-expanded="false">
                        <i class="fa-solid fa-gauge" style="color: navy;"></i>
                        <span class="nav-text" style="color: navy;">Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="{{ asset('/admin/dashboard/Blog') }}" aria-expanded="false">
                        <i class="fa-solid fa-blog" style="color: navy;"></i>
                        <span class="nav-text" style="color: navy;">Blogs</span>
                    </a>
                </li>
                <li>
                    <a href="{{ asset('/admin/dashboard/Gallery') }}" aria-expanded="false">
                        <i class="fa-solid fa-image" style="color: navy;"></i>
                        <span class="nav-text" style="color: navy;">Gallery</span>
                    </a>
                </li>
                <li>
                    <a href="{{ asset('/admin/dashboard/video') }}" aria-expanded="false">
                        <i class="fa-solid fa-video" style="color: navy;"></i>
                        <span class="nav-text" style="color: navy;">Video</span>
                    </a>
                </li>
            @endif
        </ul>

        @if(Auth::user()->type === 'SA')
            <div class="copyright" style="padding: 10px; text-align: center; font-size: 15px; position: absolute; bottom: 0; width: 100%; color: rgb(8, 8, 118);">
                <p><strong>SuperAdmin Dashboard</strong> © 2022 All Rights Reserved</p>
                <p>Made with <span class="heart"></span> by Nexapi</p>
            </div>
        @elseif(Auth::user()->type === 'A')
            <div class="copyright" style="padding: 10px; text-align: center; font-size: 15px; position: absolute; bottom: 0; width: 100%; color: rgb(8, 8, 118);">
                <p><strong>Admin Dashboard</strong> © 2022 All Rights Reserved</p>
                <p>Made with <span class="heart"></span> by Nexapi</p>
            </div>
        @endif
    </div>
</div>
<!--**********************************
    Sidebar end
***********************************-->
