<?php

declare(strict_types=1);

namespace Bjnstnkvc\FormComponents\Tests\Fixtures\Livewire;

use Livewire\Component;

class Fields extends Component
{
    /**
     * Whether the field added on request is shown.
     */
    public bool $added = false;

    /**
     * Email the visitor gives.
     */
    public string $email = '';

    /**
     * Profile details kept in a form object.
     */
    public Profile $profile;

    /**
     * Whether the visitor accepts the terms.
     */
    public bool $terms = false;

    /**
     * Country the visitor picks.
     */
    public string $country = '';

    /**
     * Plan the visitor picks.
     */
    public string $plan = '';

    /**
     * Whether the bound fields passed validation.
     */
    public bool $saved = false;

    /**
     * Add a field the first render left out.
     */
    public function add(): void
    {
        $this->added = true;
    }

    /**
     * Validate the bound fields.
     */
    public function save(): void
    {
        $this->validate([
            'email' => 'required|email',
            'profile.firstName' => 'required',
            'terms' => 'accepted',
            'country' => 'required',
            'plan' => 'required',
        ]);

        $this->saved = true;
    }

    /**
     * Render a password, the bound fields, and a search once added.
     */
    public function render(): string
    {
        return <<<'BLADE'
            <div>
                <x-form::password
                    name="password"
                    title="Password"
                />

                <x-form::email
                    wire:model="email"
                    interactive
                />

                <x-form::input wire:model="profile.firstName" />

                <x-form::checkbox wire:model="terms" />

                <x-form::select
                    wire:model="country"
                    values="Italy, Spain"
                    placeholder="Choose a country"
                />

                <x-form::radio
                    wire:model="plan"
                    value="basic"
                />

                <x-form::radio
                    wire:model="plan"
                    value="premium"
                />

                @if($added)
                    <x-form::search
                        name="search"
                        title="Search"
                    />
                @endif

                <button
                    id="add"
                    type="button"
                    wire:click="add"
                >
                    Add a Field
                </button>

                <button
                    id="save"
                    type="button"
                    wire:click="save"
                >
                    Save
                </button>

                @if($saved)
                    <output id="saved">
                        {{ $email }}, {{ $profile->firstName }}, {{ $terms ? 'Terms' : 'No terms' }}, {{ $country }}, {{ $plan }}
                    </output>
                @endif
            </div>
            BLADE;
    }
}
