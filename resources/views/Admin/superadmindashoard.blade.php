@extends('Admin.layouts.master')

@section('main-body')
       
		
		<!--**********************************
            Content body start
        ***********************************-->
        <div class="content-body">
            <!-- row -->
			<div class="container-fluid">
				<!-- Add Order -->
				<div class="modal fade" id="addOrderModalside">
					<div class="modal-dialog" role="document">
						<div class="modal-content">
							<div class="modal-header">
								<h5 class="modal-title">Create Project</h5>
								<button type="button" class="close" data-bs-dismiss="modal"><span>&times;</span>
								</button>
							</div>
							<div class="modal-body">
								<form>
									<div class="form-group">
										<label class="text-black font-w500">Project Name</label>
										<input type="text" class="form-control">
									</div>
									<div class="form-group">
										<label class="text-black font-w500">Deadline</label>
										<input type="date" class="form-control">
									</div>
									<div class="form-group">
										<label class="text-black font-w500">Client Name</label>
										<input type="text" class="form-control">
									</div>
									<div class="form-group">
										<button type="button" class="btn btn-primary">CREATE</button>
									</div>
								</form>
							</div>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-xl-6">
						<div class="row">
							<div class="col-sm-6">
    <div class="card fun">
        <div class="card-body">
            <div class="media align-items-center">
                <div class="media-body me-3">
                    <h2 class="num-text text-black font-w600">{{ $totalBlogs }}</h2>
                    <span class="fs-14">Total Blogs</span>
                </div>
                <i class="fa-solid fa-blog fa-2x text-primary"></i>
            </div>
        </div>
    </div>
</div>

<div class="col-sm-6">
    <div class="card fun">
        <div class="card-body">
            <div class="media align-items-center">
                <div class="media-body me-3">
                    <h2 class="num-text text-black font-w600">{{ $totalGalleries }}</h2>
                    <span class="fs-14">Total Galleries</span>
                </div>
                <i class="fa-solid fa-image fa-2x text-success"></i>
            </div>
        </div>
    </div>
</div>

 <!-- Total Contacts -->
            <div class="col-md-4 mb-4">
                <div class="card fun shadow-sm border-0">
                    <div class="card-body d-flex align-items-center">
                        <div class="me-3">
                            <h2 class="num-text text-black font-w600">{{ $totalContacts }}</h2>
                            <span class="fs-14">Total Contacts</span>
                        </div>
                        <i class="fa-solid fa-address-book fa-2x text-primary ms-auto"></i>
                    </div>
                </div>
            </div>

							
							
							<div class="col-xl-12">
								<div class="card">
									<div class="card-header mb-0 d-sm-flex flex-wrap d-block shadow-sm border-0 align-items-center">
										<div class="me-auto pe-3 mb-3">
											<h4 class="text-black fs-20 mb-sm-0 mb-2">Project Created</h4>
										</div>
										<div class="card-action card-tabs mb-3">
											<ul class="nav nav-tabs" id="project" role="tablist">
												<li class="nav-item" role="presentation">
													<a class="nav-link active" data-bs-toggle="tab"  href="#Daily" role="tab" aria-selected="false">
														Daily
													</a>
												</li>
												<li class="nav-item" role="presentation">
													<a class="nav-link" data-bs-toggle="tab" href="#Weekly" role="tab" aria-selected="false">
														Weekly
													</a>
												</li>
												<li class="nav-item" role="presentation">
													<a class="nav-link" data-bs-toggle="tab" href="#Monthly" role="tab" aria-selected="true">
														Monthly
													</a>
												</li>
											</ul>
										</div>
									</div>
									<div class="card-body">
										<div class="tab-content">
											<div class="tab-pane show active" id="Daily" role="tabpanel">
												<div class="d-flex align-items-center">
													<span class="fs-36 text-black font-w600 me-4">0,45%</span>
													<div>
														<svg class="me-2" width="27" height="14" viewBox="0 0 27 14" fill="none" xmlns="http://www.w3.org/2000/svg">
															<path d="M0 13.435L13.435 0L26.8701 13.435H0Z" fill="#2FCA51"/>
														</svg>
														<span>last month $563,443</span>
													</div>
												</div>
												<div id="chartTimeline"></div>
											</div>
											<div class="tab-pane" id="Weekly" role="tabpanel">
												<div class="d-flex align-items-center">
													<span class="fs-36 text-black font-w600 me-4">5,75%</span>
													<div>
														<svg class="me-2" width="27" height="14" viewBox="0 0 27 14" fill="none" xmlns="http://www.w3.org/2000/svg">
															<path d="M0 13.435L13.435 0L26.8701 13.435H0Z" fill="#2FCA51"/>
														</svg>
														<span>last month $563,443</span>
													</div>
												</div>
												<div id="chartTimeline2"></div>
											</div>
											<div class="tab-pane" id="Monthly" role="tabpanel">
												<div class="d-flex align-items-center">
													<span class="fs-36 text-black font-w600 me-4">1,20%</span>
													<div>
														<svg class="me-2" width="27" height="14" viewBox="0 0 27 14" fill="none" xmlns="http://www.w3.org/2000/svg">
															<path d="M0 13.435L13.435 0L26.8701 13.435H0Z" fill="#2FCA51"/>
														</svg>
														<span>last month $563,443</span>
													</div>
												</div>
												<div id="chartTimeline3"></div>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-xl-6 col-xxl-12 col-md-6">
								<div class="card">	
									<div class="card-header border-0 shadow-sm">
										<h4 class="fs-20 text-black font-w600">Monthly Target</h4>
										<div class="dropdown">
											<a href="javascript:void(0)" data-bs-toggle="dropdown" aria-expanded="false">
												<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
													<path d="M12 13C12.5523 13 13 12.5523 13 12C13 11.4477 12.5523 11 12 11C11.4477 11 11 11.4477 11 12C11 12.5523 11.4477 13 12 13Z" stroke="#575757" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
													<path d="M12 6C12.5523 6 13 5.55228 13 5C13 4.44772 12.5523 4 12 4C11.4477 4 11 4.44772 11 5C11 5.55228 11.4477 6 12 6Z" stroke="#575757" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
													<path d="M12 20C12.5523 20 13 19.5523 13 19C13 18.4477 12.5523 18 12 18C11.4477 18 11 18.4477 11 19C11 19.5523 11.4477 20 12 20Z" stroke="#575757" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
												</svg>
											</a>
											<div class="dropdown-menu dropdown-menu-right">
												<a class="dropdown-item" href="javascript:void(0);">Edit</a>
												<a class="dropdown-item" href="javascript:void(0);">Delete</a>
											</div>
										</div>
									</div>
									<div class="card-body text-center">
										<div id="radialChart"></div>
									</div>
								</div>
							</div>
							
						</div>
					</div>
					<div class="col-xl-6">
						<div class="row">
							<div class="col-xl-6 col-xxl-12 col-md-6">
								<div class="card">
									
									
									<div class="card-footer">
										<a href="javascript:void(0)" class="btn d-block btn-primary light dlab-load-more"   rel="ajax/recent-activities" id="RecentActivities"><strong>26</strong> Tasks More</a>
									</div>
								</div>
							</div>
							<div class="col-xl-6 col-xxl-12 col-md-6">
								<div class="card">
									<div class="card-header shadow-sm">
										<div class="me-2">
											<h4 class="fs-20 mb-0 font-w600 text-black">Upcoming Projects</h4>
										</div>
										<a href="contacts" class="plus-icon"><i class="fa fa-plus" aria-hidden="true"></i></a>
									</div>
									<div class="card-body height620 dlab-scroll" id="upcomingprojects">
										<div class="border-bottom pb-4 mb-4">
											<span class="fs-14 text-primary mb-2 d-block font-w500">Yoast Esac</span>
											<div class="d-flex">
												<p class="font-w600 me-auto mb-2"><a href="post-details" class="text-black">Redesign Kripton Mobile App</a></p>
												<div class="dropdown mb-3">
													<a href="javascript:void(0)" data-bs-toggle="dropdown" aria-expanded="false">
														<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
															<path d="M12 13C12.5523 13 13 12.5523 13 12C13 11.4477 12.5523 11 12 11C11.4477 11 11 11.4477 11 12C11 12.5523 11.4477 13 12 13Z" stroke="#575757" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
															<path d="M12 6C12.5523 6 13 5.55228 13 5C13 4.44772 12.5523 4 12 4C11.4477 4 11 4.44772 11 5C11 5.55228 11.4477 6 12 6Z" stroke="#575757" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
															<path d="M12 20C12.5523 20 13 19.5523 13 19C13 18.4477 12.5523 18 12 18C11.4477 18 11 18.4477 11 19C11 19.5523 11.4477 20 12 20Z" stroke="#575757" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
														</svg>
													</a>
													<div class="dropdown-menu dropdown-menu-right">
														<a class="dropdown-item" href="javascript:void(0);">Edit</a>
														<a class="dropdown-item" href="javascript:void(0);">Delete</a>
													</div>
												</div>
											</div>
											<div class="mb-3"><i class="fa fa-calendar-o me-3" aria-hidden="true"></i>Created on Sep 8th, 2020</div>
											<div class="media align-items-center">
												<div class="d-inline-block me-3 position-relative donut-chart-sale">
													<span class="donut1" data-peity='{ "fill": ["var(--primary)", "rgba(200, 200, 200, 0.5)"],   "innerRadius": 30, "radius": 10}'>5/8</span>
													<small class="text-primary fs-30">
														<i class="fa fa-bolt" aria-hidden="true"></i>
													</small>
												</div>
												<div class="media-body">
													<p class="mb-1">Deadline</p>
													<span class="text-black font-w600">Tuesday,  Sep 29th 2020</span>
												</div>
											</div>
										</div>
										<div class="border-bottom pb-4 mb-4">
											<span class="fs-14 text-primary mb-2 d-block font-w500">Yoast Esac</span>
											<div class="d-flex">
												<p class="font-w600 me-auto mb-2"><a href="post-details" class="text-black">Build Branding Persona for Etza.id</a></p>
												<div class="dropdown mb-3">
													<a href="javascript:void(0)" data-bs-toggle="dropdown" aria-expanded="false">
														<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
															<path d="M12 13C12.5523 13 13 12.5523 13 12C13 11.4477 12.5523 11 12 11C11.4477 11 11 11.4477 11 12C11 12.5523 11.4477 13 12 13Z" stroke="#575757" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
															<path d="M12 6C12.5523 6 13 5.55228 13 5C13 4.44772 12.5523 4 12 4C11.4477 4 11 4.44772 11 5C11 5.55228 11.4477 6 12 6Z" stroke="#575757" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
															<path d="M12 20C12.5523 20 13 19.5523 13 19C13 18.4477 12.5523 18 12 18C11.4477 18 11 18.4477 11 19C11 19.5523 11.4477 20 12 20Z" stroke="#575757" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
														</svg>
													</a>
													<div class="dropdown-menu dropdown-menu-right">
														<a class="dropdown-item" href="javascript:void(0);">Edit</a>
														<a class="dropdown-item" href="javascript:void(0);">Delete</a>
													</div>
												</div>
											</div>
											<div class="mb-3"><i class="fa fa-calendar-o me-3" aria-hidden="true"></i>Created on Sep 8th, 2020</div>
											<div class="media align-items-center">
												<div class="d-inline-block me-3 position-relative donut-chart-sale">
													<span class="donut1" data-peity='{ "fill": ["var(--primary)", "rgba(200, 200, 200, 0.5)"],   "innerRadius": 30, "radius": 10}'>2/8</span>
													<small class="text-primary fs-30">
														<i class="fa fa-bolt" aria-hidden="true"></i>
													</small>
												</div>
												<div class="media-body">
													<p class="mb-1">Deadline</p>
													<span class="text-black font-w600">Tuesday,  Sep 29th 2020</span>
												</div>
											</div>
										</div>
										<div class="pb-4">
											<span class="fs-14 text-primary mb-2 d-block font-w500">Yoast Esac</span>
											<div class="d-flex">
												<p class="font-w600 me-auto mb-2"><a href="post-details" class="text-black">Manage SEO for Eclan Company Profile</a></p>
												<div class="dropdown mb-3">
													<a href="javascript:void(0)" data-bs-toggle="dropdown" aria-expanded="false">
														<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
															<path d="M12 13C12.5523 13 13 12.5523 13 12C13 11.4477 12.5523 11 12 11C11.4477 11 11 11.4477 11 12C11 12.5523 11.4477 13 12 13Z" stroke="#575757" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
															<path d="M12 6C12.5523 6 13 5.55228 13 5C13 4.44772 12.5523 4 12 4C11.4477 4 11 4.44772 11 5C11 5.55228 11.4477 6 12 6Z" stroke="#575757" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
															<path d="M12 20C12.5523 20 13 19.5523 13 19C13 18.4477 12.5523 18 12 18C11.4477 18 11 18.4477 11 19C11 19.5523 11.4477 20 12 20Z" stroke="#575757" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
														</svg>
													</a>
													<div class="dropdown-menu dropdown-menu-right">
														<a class="dropdown-item" href="javascript:void(0);">Edit</a>
														<a class="dropdown-item" href="javascript:void(0);">Delete</a>
													</div>
												</div>
											</div>
											<div class="mb-3"><i class="fa fa-calendar-o me-3" aria-hidden="true"></i>Created on Sep 8th, 2020</div>
											<div class="media align-items-center">
												<div class="d-inline-block me-3 position-relative donut-chart-sale">
													<span class="donut1" data-peity='{ "fill": ["var(--primary)", "rgba(200, 200, 200, 0.5)"],   "innerRadius": 30, "radius": 10}'>7/8</span>
													<small class="text-primary fs-30">
														<i class="fa fa-bolt" aria-hidden="true"></i>
													</small>
												</div>
												<div class="media-body">
													<p class="mb-1">Deadline</p>
													<span class="text-black font-w600">Tuesday,  Sep 29th 2020</span>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-xl-12">
								
							</div>
						</div>
					</div>
				</div>
            </div>
        </div>
        <!--**********************************
            Content body end
        ***********************************-->

@endsection       