@extends('layouts.admin')

@section('page-title', 'Trial Request Details')

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('admin.trial-intakes.index') }}" class="text-sm text-red-600 hover:text-red-700 font-medium mb-2 inline-flex items-center">
                <i class="fas fa-arrow-left mr-2"></i> Back to All Requests
            </a>
            <h1 class="text-2xl font-bold text-gray-900 mt-2">Trial Request Details</h1>
            <p class="text-sm text-gray-600 mt-1">Submitted on {{ $trialIntake->created_at->format('d M Y, h:i A') }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Personal Information --}}
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h2 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-user text-red-600 mr-2"></i>
                Personal Information
            </h2>
            <dl class="space-y-3">
                <div>
                    <dt class="text-xs font-medium text-gray-500 uppercase">Name</dt>
                    <dd class="text-sm text-gray-900 font-medium mt-1">{{ $trialIntake->name }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-gray-500 uppercase">Email</dt>
                    <dd class="text-sm text-gray-900 mt-1">
                        <a href="mailto:{{ $trialIntake->email }}" class="text-red-600 hover:text-red-700">
                            {{ $trialIntake->email }}
                        </a>
                    </dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-gray-500 uppercase">Phone</dt>
                    <dd class="text-sm text-gray-900 mt-1">
                        @if($trialIntake->phone)
                            <a href="tel:{{ $trialIntake->phone }}" class="text-red-600 hover:text-red-700">
                                {{ $trialIntake->phone }}
                            </a>
                        @else
                            <span class="text-gray-400">N/A</span>
                        @endif
                    </dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-gray-500 uppercase">City</dt>
                    <dd class="text-sm text-gray-900 mt-1">{{ $trialIntake->city }}</dd>
                </div>
            </dl>
        </div>

        {{-- Trial Details --}}
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h2 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-clipboard-list text-red-600 mr-2"></i>
                Trial Details
            </h2>
            <dl class="space-y-3">
                <div>
                    <dt class="text-xs font-medium text-gray-500 uppercase">Trial Type</dt>
                    <dd class="mt-1">
                        <span class="px-3 py-1 text-sm font-semibold rounded-full {{ $trialIntake->type === 'free' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                            {{ ucfirst($trialIntake->type) }} Trial
                        </span>
                    </dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-gray-500 uppercase">Profession</dt>
                    <dd class="text-sm text-gray-900 mt-1">{{ $trialIntake->meta['profession'] ?? 'N/A' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-gray-500 uppercase">Yoga Experience</dt>
                    <dd class="text-sm text-gray-900 mt-1">{{ $trialIntake->meta['yoga_level'] ?? 'N/A' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-gray-500 uppercase">Referral Source</dt>
                    <dd class="text-sm text-gray-900 mt-1">{{ $trialIntake->meta['referral_source'] ?? 'N/A' }}</dd>
                </div>
            </dl>
        </div>

        {{-- Health & Goals --}}
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h2 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-heartbeat text-red-600 mr-2"></i>
                Health & Goals
            </h2>
            <dl class="space-y-3">
                <div>
                    <dt class="text-xs font-medium text-gray-500 uppercase">Medical Conditions</dt>
                    <dd class="text-sm text-gray-900 mt-1">{{ $trialIntake->medical_conditions ?: 'None' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-gray-500 uppercase">Primary Goal</dt>
                    <dd class="text-sm text-gray-900 mt-1">{{ $trialIntake->meta['reason'] ?? 'N/A' }}</dd>
                    @if(!empty($trialIntake->meta['reason_other']))
                        <dd class="text-xs text-gray-600 mt-1 italic">{{ $trialIntake->meta['reason_other'] }}</dd>
                    @endif
                </div>
                <div>
                    <dt class="text-xs font-medium text-gray-500 uppercase">Nutrition Interest</dt>
                    <dd class="text-sm text-gray-900 mt-1">{{ $trialIntake->meta['nutrition_interest'] ?? 'N/A' }}</dd>
                </div>
            </dl>
        </div>
    </div>

    {{-- Additional Information --}}
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <h2 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
            <i class="fas fa-info-circle text-red-600 mr-2"></i>
            Additional Information
        </h2>
        <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <dt class="text-xs font-medium text-gray-500 uppercase">Industry Association</dt>
                <dd class="text-sm text-gray-900 mt-1">{{ $trialIntake->meta['fitness_association'] ?? 'N/A' }}</dd>
                @if(!empty($trialIntake->meta['fitness_association_other']))
                    <dd class="text-xs text-gray-600 mt-1 italic">{{ $trialIntake->meta['fitness_association_other'] }}</dd>
                @endif
            </div>
            <div>
                <dt class="text-xs font-medium text-gray-500 uppercase">User Account</dt>
                <dd class="text-sm text-gray-900 mt-1">
                    @if($trialIntake->user)
                        <a href="{{ route('admin.users.show', $trialIntake->user) }}" class="text-red-600 hover:text-red-700 font-medium">
                            View User Profile
                        </a>
                    @else
                        <span class="text-gray-400">User not found</span>
                    @endif
                </dd>
            </div>
        </dl>
    </div>
</div>
@endsection
