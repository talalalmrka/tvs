
<div>
	<h3>Test</h3>
	<fgx:card>
		<fgx:card-header>
			<h3 class="card-title">
				Sortable
			</h3>
		</fgx:card-header>
		<fgx:card-body>
			<fgx:status class="mb-4"/>
			<div wire:sort="sortItem" class="grid grid-cols-2 gap-4">
				@foreach($slides as $slide)
					<div wire:sort:item="{{ $slide['id'] }}" class="col relative shadow p-3 border rounded-2xl">
						<div wire:sort:handle>
							<i class="icon bi-list"></i>
						</div>
						<div class="text-sm">Order: {{ $slide['order'] }}</div>
						<div class="text-sm">Id: {{ $slide['id'] }}</div>
						<h5>{{ $slide['name'] }}</h5>
					</div>
				@endforeach
			</div>
		</fgx:card-body>
		<fgx:card-footer class="flex items-center justify-between">
				<button wire:click="showStatus" type="button" class="btn btn-primary">
					Show status
				</button>
				<button wire:click="loadSlides" type="button" class="btn btn-secondary">
					Reset
				</button>
		</fgx:card-footer>
	</fgx:card>

	<pre>
		@php
		print_r($slides);
		@endphp
	</pre>
</div>