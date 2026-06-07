<?php

namespace App\Http\Livewire;

use Livewire\Component;

class LeadCaptureForm extends Component
{
  public string $name = '';
  public string $company = '';
  public string $email = '';
  public string $whatsapp = '';
  public string $service = '';
  public string $message = '';
  public bool $submitted = false;

  protected function rules(): array
  {
    return [
      'name' => ['required', 'string', 'max:80'],
      'company' => ['nullable', 'string', 'max:120'],
      'email' => ['required', 'email', 'max:120'],
      'whatsapp' => ['nullable', 'string', 'max:30'],
      'service' => ['required', 'string', 'max:80'],
      'message' => ['nullable', 'string', 'max:500'],
    ];
  }

  public function submit(): void
  {
    $validated = $this->validate();

    // TODO: En la siguiente fase, enviar estos datos a un webhook de n8n o guardarlos en la base de datos.
    $this->submitted = true;
    $this->reset(['name', 'company', 'email', 'whatsapp', 'service', 'message']);

    $this->dispatchBrowserEvent('lead-submitted');
  }

  public function render()
  {
    return view('livewire.lead-capture-form');
  }
}
