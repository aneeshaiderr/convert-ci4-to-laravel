{{-- Assumptions: controller passes `user` and `userGroups` and `current_uri` --}}

<div class="content-wrapper">

	<aside
		id="sidebar" class="text-white vh-100 p-3">
		<!-- Sidebar Brand -->
		<div class="text-center mb-4">
			<h5 class="fw-bold">Hotel Reservation</h5>
		</div>

		<!-- User Profile Section -->
		<div class="text-center mb-3">
			<img src="{{ asset('assets_dashboard/img/avatar.jpg') }}" class="rounded-circle img-fluid mb-2" alt="User Avatar" style="width:80px; height:80px;">
			<div class="mb-0">
				<small class="text-secondary mb-0">
					@if(in_array('super-admin', $userGroups))
						Super Admin
					@elseif(in_array('staff', $userGroups))
						Staff
					@elseif(in_array('user', $userGroups))
						User
					@else
						Guest
					@endif
				</small>
			</div>
		</div>

		<hr
		class="border-secondary">

		<!-- Sidebar Navigation -->
		<ul
			class="nav flex-column">

			{{-- Dashboards for super-admin only --}}
			@if(in_array('super-admin', $userGroups))
				<li class="nav-item">
					<a class="nav-link text-white" data-bs-toggle="collapse" href="#dashboards" role="button" aria-expanded="false" aria-controls="dashboards">
						<i class="fas fa-sliders-h"></i>
						Dashboards
					</a>
					<div class="collapse" id="dashboards">
						<ul class="nav flex-column ms-3">
							<li class="nav-item">
								<a href="{{ url('analytics') }}" class="nav-link text-white {{ $current_uri == 'analytics' ? 'active bg-dark text-white' : '' }}">
									Analytics
								</a>
							</li>
							<li class="nav-item">
								<a href="{{ url('setting') }}" class="nav-link text-white {{ $current_uri == 'setting' ? 'active bg-dark text-white' : '' }}">
									Settings
								</a>
							</li>
						</ul>
					</div>
				</li>
			@endif

			{{-- Pages Section --}}
			<li class="nav-item">
				<a class="nav-link text-white" data-bs-toggle="collapse" href="#pages" role="button" aria-expanded="false" aria-controls="pages">
					<i class="fas fa-th-large"></i>
					Pages
				</a>
				<div class="collapse" id="pages">
					<ul class="nav flex-column ms-3">

						@if(in_array('super-admin', $userGroups))
							<li class="nav-item">
								<a href="{{ url('user') }}" class="nav-link text-white {{ $current_uri == 'user' ? 'active bg-dark text-white' : '' }}">Users</a>
							</li>
							<li class="nav-item">
								<a href="{{ url('hotel') }}" class="nav-link text-white {{ $current_uri == 'hotel' ? 'active bg-dark text-white' : '' }}">Hotels</a>
							</li>
							<li class="nav-item">
								<a href="{{ url('rooms') }}" class="nav-link text-white {{ $current_uri == 'rooms' ? 'active bg-dark text-white' : '' }}">Rooms</a>
							</li>
							<li class="nav-item">
								<a href="{{ url('services') }}" class="nav-link text-white {{ $current_uri == 'services' ? 'active bg-dark text-white' : '' }}">Services</a>
							</li>
							<li class="nav-item">
								<a href="{{ url('discount') }}" class="nav-link text-white {{ $current_uri == 'discount' ? 'active bg-dark text-white' : '' }}">Discounts</a>
							</li>
							<li class="nav-item">
								<a href="{{ url('reservation') }}" class="nav-link text-white {{ $current_uri == 'reservation' ? 'active bg-dark text-white' : '' }}">Reservations</a>
							</li>
							<li class="nav-item">
								<a href="{{ url('payment') }}" class="nav-link text-white {{ $current_uri == 'payment' ? 'active bg-dark text-white' : '' }}">Payments</a>
							</li>
							<li class="nav-item">
								<a href="{{ url('permission') }}" class="nav-link text-white {{ $current_uri == 'permission' ? 'active bg-dark text-white' : '' }}">Permissions</a>
							</li>

						@elseif(in_array('staff', $userGroups))
							<li class="nav-item">
								<a href="{{ url('user') }}" class="nav-link text-white {{ $current_uri == 'user' ? 'active bg-dark text-white' : '' }}">Users</a>
							</li>
							<li class="nav-item">
								<a href="{{ url('reservation') }}" class="nav-link text-white {{ $current_uri == 'reservation' ? 'active bg-dark text-white' : '' }}">Reservations</a>
							</li>
							<li class="nav-item">
								<a href="{{ url('services') }}" class="nav-link text-white {{ $current_uri == 'services' ? 'active bg-dark text-white' : '' }}">Services</a>
							</li>
							<li class="nav-item">
								<a href="{{ url('rooms') }}" class="nav-link text-white {{ $current_uri == 'rooms' ? 'active bg-dark text-white' : '' }}">Rooms</a>
							</li>
							<li class="nav-item">
								<a href="{{ url('discount') }}" class="nav-link text-white {{ $current_uri == 'discount' ? 'active bg-dark text-white' : '' }}">Discounts</a>
							</li>

						@elseif(in_array('user', $userGroups))
							<li class="nav-item">
								<a href="{{ url('user') }}" class="nav-link text-white {{ $current_uri == 'user' ? 'active bg-dark text-white' : '' }}">My Profile</a>
							</li>
							<li class="nav-item">
								<a href="{{ url('reservation') }}" class="nav-link text-white {{ $current_uri == 'reservation' ? 'active bg-dark text-white' : '' }}">My Reservations</a>
							</li>

						@else
							<li class="nav-item">
								<a href="{{ url('login') }}" class="nav-link text-white">Login</a>
							</li>
						@endif

					</ul>
				</div>
			</li>

		</ul>
	</aside>

</div>