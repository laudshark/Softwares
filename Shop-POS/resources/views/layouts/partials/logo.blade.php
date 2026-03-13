<div class="row text-center">
	@if(businessBrandHasUploadedLogo() || file_exists(public_path('uploads/logo.png')))
		<div class="col-xs-12">
			<img src="{{ businessBrandLogoUrl('full') }}" class="img-rounded" alt="{{ businessBrandName('Shop POS') }}" width="150" style="margin-bottom: 30px;">
		</div>
	@else
		<div class="col-xs-12">
			<img src="{{ businessBrandLogoUrl('full') }}" alt="{{ businessBrandName('Shop POS') }}" width="260" style="margin-bottom: 30px;">
		</div>
    @endif
</div>
