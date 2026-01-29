<?php

use Livewire\Component;
use App\Models\Screen;
use App\Models\TimeSlot;
use App\Models\Slide;
use App\Traits\WithToast;
use Illuminate\Support\Facades\DB;

new class extends Component
{
	use WithToast;
    public TimeSlot $timeSlot;
    public $slides = [];
    public function mount(): void
    {
    	// $this->loadTimeSlot();
    	$this->loadSlides();
        /*$this->timeSlot = Screen::first()
            ->timeSlots()
            ->with(['slides' => fn ($q) => $q->orderBy('order')])
            ->first();*/
    }
    
    public function loadTimeSlot(){
    	$this->timeSlot = Screen::first()
            ->timeSlots()
            ->with(['slides' => fn ($q) => $q->orderBy('order')])
            ->first();
    }
    public function loadSlides(){
    	$this->slides = Screen::first()
            ->timeSlots()
            ->with(['slides' => fn ($q) => $q->orderBy('order')])
            ->first()
            ->slides
            ->toArray();
    }
    public function sortItem(int $slideId, int $newPosition): void
    {
    	$slides = $this->slides;
    	$oldPosition = collect($slides)->search(fn($item, $key) => $item['id'] == $slideId);
    	$slides = $this->moveSlide($slides, $oldPosition, $newPosition);
    	foreach($slides as $i => $slide){
    		$slides[$i]['order'] = $i;
    	}
    	$this->slides = $slides;
    	$this->notify($slideId, $newPosition);
    }
    public function sortItemmm(int $slideId, int $newPosition): void
    {
    	$slides = $this->slides;
    	$slide = collect($slides)
    	->where('id', $slideId)
    	->first();
    	$oldPosition = data_get($slide, 'position');
    	if ($oldPosition === $newPosition) {
    		return;
    	}
    	foreach ($slides as $i => $item) {
    		$order = $item['order'];
    		if ($newPosition > $oldPosition && $order > ($oldPosition + 1) && $order < $newPosition) {
    			$slides[$i]['order'] = $order + 1;
    			continue;
    		}
    		if ($newPosition < $oldPosition && $order > $oldPosition && $order < $newPosition) {
    			$slides[$i]['order'] = $order - 1;
    			continue;
    		}
    		if($item['id'] == $slide['id']){
    			$slides[$i]['order'] = $newPosition;
    			continue;
    		}
    	}
    	$this->slides = $slides;
    	// $this->slides = collect($slides)->sortBy('order')->toArray();
    	$this->notify($slideId, $newPosition);
    }
    
    public function moveSlide($array, $from_position, $to_position){
    	$removed_item = array_splice($array, $from_position, 1);
    	// Check if the item was successfully removed
    	if (!empty($removed_item)) {
    		// 2. Insert the removed element into the new position
    		array_splice($array, $to_position, 0, $removed_item);
    	}
    	return $array;
    }
    /**
     * wire:sort handler
     */
    public function sortItemm(int $slideId, int $newPosition): void
    {
        DB::transaction(function () use ($slideId, $newPosition) {

            $slide = Slide::where('id', $slideId)
                ->where('time_slot_id', $this->timeSlot->id)
                ->lockForUpdate()
                ->firstOrFail();

            $oldPosition = $slide->order;

            if ($oldPosition === $newPosition) {
                return;
            }

            if ($newPosition > $oldPosition) {
                Slide::where('time_slot_id', $this->timeSlot->id)
                    ->whereBetween('order', [$oldPosition + 1, $newPosition])
                    ->decrement('order');
            } else {
                Slide::where('time_slot_id', $this->timeSlot->id)
                    ->whereBetween('order', [$newPosition, $oldPosition - 1])
                    ->increment('order');
            }

            $slide->update([
                'order' => $newPosition,
            ]);
        });
        
        $this->loadTimeSlot();
        $this->notify($slideId, $newPosition);
    }
    /*public function mount(){
    	$screen = Screen::first();
    	$this->timeSlot = Screen::first()->timeSlots->first();

    }
    public function sortItem($item, $position)
    {
    	
        $slide = $this->timeSlot->slides()->findOrFail($item);
        $slide->update([
        	'order' => $position,
        ]);
        $this->status("updated item: $item, position: $position");
 
        // Update the item's position in the database and re-order other items...
    }*/
    
    public function notify(int $slideId, $newPosition){
    	$this->status("Slide order updated item: $slideId, position: $newPosition");
    }
};