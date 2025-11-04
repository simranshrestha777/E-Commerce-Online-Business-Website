@extends('admin.layouts.app')

@section('content')
<section class="content-header">
	<div class="container-fluid">
		<div class="row mb-2">
			<div class="col-sm-6">
				<h1>Dashboard</h1>
			</div>
		</div>
	</div>
</section>

<section class="content">
	<div class="container-fluid">
		<div class="row">
			<!-- Total Orders -->
			<div class="col-lg-4 col-6">
				<div class="small-box card">
					<div class="inner">
						<h3>{{ $totalOrders }}</h3>
						<p>Total Orders</p>
					</div>
					<div class="icon">
						<i class="ion ion-bag"></i>
                    </div>
					<a href="{{ route('admin.orders.index') }}" class="small-box-footer text-dark">More info <i class="fas fa-arrow-circle-right"></i></a>
				</div>
			</div>

			<!-- Total Customers -->
			<div class="col-lg-4 col-6">
				<div class="small-box card">
					<div class="inner">
						<h3>{{ $totalCustomers }}</h3>
						<p>Total Customers</p>
					</div>
					<div class="icon">
						<i class="ion ion-stats-bars"></i>
					</div>
					<a href="javascript:void(0);" class="small-box-footer">&nbsp;</a>
				</div>
			</div>

			<!-- Total Sales -->
			<div class="col-lg-4 col-6">
				<div class="small-box card">
					<div class="inner">
						<h3>Rs.{{ number_format($totalSales, 2) }}</h3>
						<p>Total Sales</p>
					</div>
					<div class="icon">
						<i class="ion ion-person-add"></i>
					</div>
					<a href="javascript:void(0);" class="small-box-footer">&nbsp;</a>
				</div>
			</div>
		</div>
	</div>
</section>
@endsection
