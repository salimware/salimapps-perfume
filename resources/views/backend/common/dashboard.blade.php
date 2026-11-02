@extends('backend.common.main')

@section('title', 'Beranda')

@section('content')
<div class="content-wrapper">
	<div class="page-heading">
		<h1 class="page-title">{{ $title }}</h1>
		<div class="card">
			<div class="card-body">
				<nav aria-label="breadcrumb">
					<ol class="breadcrumb">
						
					</ol>
				</nav>
			</div>
		</div>
	</div>
	<div class="page-content fade-in-up">
		<div class="row">
			<div class="col-md-12">
				<div class="ibox">
					<div class="ibox-head">
						<div class="ibox-title">title</div>
						<div class="ml-auto">
							<a href="#" id="button-add" data-toggle="tooltip" title="Add New" data-loading-text="<i class='fa fa-spinner fa-spin'></i> Loading..." class="btn btn-success"><i class="fa fa-plus"></i></a>
							<button type="button" id="btn-delete" data-toggle="tooltip" title="Delete Data" data-loading-text="<i class='fa fa-spinner fa-spin'></i> Loading..." class="btn btn-danger"><i class="fa fa-trash-o"></i></button>
						</div>
					</div>
					<div class="ibox-body">

					</div>
				</div>
			</div>
		</div>
	</div>
</div>
@endsection