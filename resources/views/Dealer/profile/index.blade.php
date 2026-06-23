@php
    $avatarUrl = $dealer?->avatar_path ? Storage::url($dealer->avatar_path) : 'https://i.pravatar.cc/160?img=' . (($dealer?->id ?? 1) % 70 + 1);
@endphp

<section class="dashboard-content">
    @if (session('message'))
        <div class="flash-card">{{ session('message') }}</div>
    @endif

    <div class="hero-card">
        <div>
            <div class="eyebrow">Dealer Profile</div>
            <h1>{{ $dealer?->business_name ?: $dealer?->name }}</h1>
            <p>View and edit your dealer account, business information, password, and brand image from one polished workspace.</p>
        </div>
        <div class="hero-meta">
            <div class="hero-chip"><span>Dealer Name</span><strong>{{ $dealer?->name }}</strong></div>
            <div class="hero-chip"><span>Business Email</span><strong>{{ $dealer?->business_email ?: ($dealer?->email ?: '-') }}</strong></div>
            <div class="hero-chip"><span>GST Number</span><strong>{{ $dealer?->gst_number ?: '-' }}</strong></div>
        </div>
    </div>

    <div class="chart-card">
        <div class="profile-header">
            <div class="profile-user">
                <img src="{{ $avatarFile ? $avatarFile->temporaryUrl() : $avatarUrl }}" alt="{{ $dealer?->name }}" class="profile-avatar">
                <div>
                    <h3>{{ $dealer?->name }}</h3>
                    <p>{{ $dealer?->business_name ?: 'Add your business information to complete the profile.' }}</p>
                </div>
            </div>
            <div class="profile-tabs">
                <button type="button" wire:click="setTab('profile')" class="tab-btn {{ $activeTab === 'profile' ? 'active' : '' }}">Profile</button>
                <button type="button" wire:click="setTab('image')" class="tab-btn {{ $activeTab === 'image' ? 'active' : '' }}">Logo / Image</button>
                <button type="button" wire:click="setTab('password')" class="tab-btn {{ $activeTab === 'password' ? 'active' : '' }}">Change Password</button>
            </div>
        </div>

        @if ($activeTab === 'profile')
            <form wire:submit="saveProfile" class="profile-form-grid">
                <div class="form-card"><label>Title</label><input type="text" wire:model.defer="title" placeholder="Mr / Ms / Dr">@error('title') <span class="field-error">{{ $message }}</span> @enderror</div>
                <div class="form-card"><label>Username</label><input type="text" wire:model.defer="username" placeholder="Username">@error('username') <span class="field-error">{{ $message }}</span> @enderror</div>
                <div class="form-card"><label>First Name</label><input type="text" wire:model.defer="firstname" placeholder="First name">@error('firstname') <span class="field-error">{{ $message }}</span> @enderror</div>
                <div class="form-card"><label>Middle Name</label><input type="text" wire:model.defer="middlename" placeholder="Middle name">@error('middlename') <span class="field-error">{{ $message }}</span> @enderror</div>
                <div class="form-card"><label>Last Name</label><input type="text" wire:model.defer="lastname" placeholder="Last name">@error('lastname') <span class="field-error">{{ $message }}</span> @enderror</div>
                <div class="form-card"><label>Gender</label><select wire:model.defer="gender"><option value="">Select gender</option><option value="Male">Male</option><option value="Female">Female</option><option value="Other">Other</option></select>@error('gender') <span class="field-error">{{ $message }}</span> @enderror</div>
                <div class="form-card"><label>Date of Birth</label><input type="date" wire:model.defer="date_of_birth">@error('date_of_birth') <span class="field-error">{{ $message }}</span> @enderror</div>
                <div class="form-card"><label>Personal Email</label><input type="email" wire:model.defer="email" placeholder="Email">@error('email') <span class="field-error">{{ $message }}</span> @enderror</div>
                <div class="form-card"><label>Mobile Number</label><input type="text" wire:model.defer="mobile" placeholder="Mobile">@error('mobile') <span class="field-error">{{ $message }}</span> @enderror</div>
                <div class="form-card"><label>Telephone</label><input type="text" wire:model.defer="telephone" placeholder="Telephone">@error('telephone') <span class="field-error">{{ $message }}</span> @enderror</div>
                <div class="form-card"><label>Business Name</label><input type="text" wire:model.defer="business_name" placeholder="Business name">@error('business_name') <span class="field-error">{{ $message }}</span> @enderror</div>
                <div class="form-card"><label>Business Code</label><input type="text" wire:model.defer="business_code" placeholder="Dealer code">@error('business_code') <span class="field-error">{{ $message }}</span> @enderror</div>
                <div class="form-card"><label>Business Email</label><input type="email" wire:model.defer="business_email" placeholder="Business email">@error('business_email') <span class="field-error">{{ $message }}</span> @enderror</div>
                <div class="form-card"><label>Business Mobile</label><input type="text" wire:model.defer="business_mobile" placeholder="Business mobile">@error('business_mobile') <span class="field-error">{{ $message }}</span> @enderror</div>
                <div class="form-card full-span"><label>Business Address</label><textarea wire:model.defer="business_address" placeholder="Business address"></textarea>@error('business_address') <span class="field-error">{{ $message }}</span> @enderror</div>
                <div class="form-card"><label>City</label><input type="text" wire:model.defer="city" placeholder="City">@error('city') <span class="field-error">{{ $message }}</span> @enderror</div>
                <div class="form-card"><label>State</label><input type="text" wire:model.defer="state" placeholder="State">@error('state') <span class="field-error">{{ $message }}</span> @enderror</div>
                <div class="form-card"><label>Postal Code</label><input type="text" wire:model.defer="postal_code" placeholder="Postal code">@error('postal_code') <span class="field-error">{{ $message }}</span> @enderror</div>
                <div class="form-card"><label>GST Number</label><input type="text" wire:model.defer="gst_number" placeholder="GST number">@error('gst_number') <span class="field-error">{{ $message }}</span> @enderror</div>
                <div class="form-actions full-span"><button type="submit" class="primary-action">Save Profile</button></div>
            </form>
        @endif

        @if ($activeTab === 'image')
            <form wire:submit="saveImage" class="image-grid" enctype="multipart/form-data">
                <div class="image-preview-card">
                    <img src="{{ $avatarFile ? $avatarFile->temporaryUrl() : $avatarUrl }}" alt="Preview" class="image-preview">
                    <p class="hint-text">Upload your profile logo or business image. Square images look best here.</p>
                </div>
                <div class="image-upload-card">
                    <label>Upload Logo / Image</label>
                    <input type="file" wire:model="avatarFile" accept="image/*">
                    @error('avatarFile') <span class="field-error">{{ $message }}</span> @enderror
                    <div wire:loading wire:target="avatarFile" class="hint-text">Preparing image preview...</div>
                    <div class="form-actions"><button type="submit" class="primary-action">Update Image</button></div>
                </div>
            </form>
        @endif

        @if ($activeTab === 'password')
            <form wire:submit="changePassword" class="password-panel">
                <div class="form-card full-span"><label>Current Password</label><input type="password" wire:model.defer="currentPassword" placeholder="Current password">@error('currentPassword') <span class="field-error">{{ $message }}</span> @enderror</div>
                <div class="form-card"><label>New Password</label><input type="password" wire:model.defer="newPassword" placeholder="New password">@error('newPassword') <span class="field-error">{{ $message }}</span> @enderror</div>
                <div class="form-card"><label>Confirm New Password</label><input type="password" wire:model.defer="newPasswordConfirmation" placeholder="Confirm new password">@error('newPasswordConfirmation') <span class="field-error">{{ $message }}</span> @enderror</div>
                <div class="form-actions full-span"><button type="submit" class="primary-action">Change Password</button></div>
            </form>
        @endif
    </div>
</section>
