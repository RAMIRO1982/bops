<?php

use App\Models\Community;
use App\Models\User;
use function Livewire\Volt\{state, computed, on};

state(['showModal' => false, 'members' => [], 'community_name' => '']);

on(['show-community-members' => function (Community $community = null) {
    $this->members = User::when($community->id, function ($query) use ($community) {
        $query->where('community_id', $community->id);
    })->get();

    $this->community_name = $community->name ?? 'The entire BOPS community';
    $this->showModal = true;
}]);
?>

<div>
    <flux:modal wire:model.self="showModal" variant="flyout" class="space-y-6">
        <div>
            <flux:heading size="lg">{{ __('Community') . ': ' . $this->community_name }}</flux:heading>
            <flux:subheading>{{ count($this->members) . ' ' . __('Members') }}</flux:subheading>
        </div>
        <div class="space-y-4">
            @foreach($members as $member)
                <div class="flex items>center space-x-4">
                    <div class="flex flex-row items-center justify-start mt-1">
                        <img src="{{ $member->profile_photo_url }}"
                             alt="{{ $member->full_name }}" class="hidden md:block rounded-full mr-2 size-8">
                        <div>
                            <flux:heading class="!mb-1">{{ $member->full_name }}</flux:heading>
                            <flux:subheading class="text-xs">
                                <span>{{ $member->company->name }}</span>
                                @if(isset($member->department))
                                    <span class="hidden md:inline-block">&nbsp;|&nbsp;&nbsp;{{ $member->department->name }}</span>
                                @endif
                                @if(isset($member->position))
                                    <span class="inline-block">&nbsp;|&nbsp;&nbsp;{{ $member->position->name }}</span>
                                @endif
                            </flux:subheading>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </flux:modal>
</div>
