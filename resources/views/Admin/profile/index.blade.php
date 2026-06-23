@php
    $avatarUrl = $admin?->avatar_path ? Storage::url($admin->avatar_path) : 'https://i.pravatar.cc/160?img=12';
@endphp

<section class="dashboard-content">
    @if (session('message'))
        <div class="flash-card">{{ session('message') }}</div>
    @endif

    <div class="hero-card">
        <div>
            <div class="eyebrow">Account Center</div>
            <h1>{{ $admin?->name ?? 'Administrator' }}</h1>
            <p>Manage your personal details, update your profile image, and change your password from one place.</p>
        </div>
        <div class="hero-meta">
            <div class="hero-chip"><span>Group</span><strong>{{ $admin?->group_label ?? 'Admin' }}</strong></div>
            <div class="hero-chip"><span>Username</span><strong>{{ $admin?->username ?? 'admin' }}</strong></div>
            <div class="hero-chip"><span>Status</span><strong>{{ ($admin?->is_active ?? false) ? 'Active' : 'Inactive' }}</strong></div>
        </div>
    </div>

    <div class="chart-card profile-shell">
        <div class="profile-header">
            <div class="profile-user">
                <img src="{{ $avatarUrl }}" alt="{{ $admin?->name }}" class="profile-avatar">
                <div>
                    <h3>{{ $admin?->name ?? 'Administrator' }}</h3>
                    <p>{{ $admin?->email ?: 'No email added yet' }}</p>
                </div>
            </div>
            <div class="profile-tabs">
                <button type="button" wire:click="setTab('profile')" class="tab-btn {{ $activeTab === 'profile' ? 'active' : '' }}">Profile</button>
                <button type="button" wire:click="setTab('image')" class="tab-btn {{ $activeTab === 'image' ? 'active' : '' }}">Image</button>
                <button type="button" wire:click="setTab('password')" class="tab-btn {{ $activeTab === 'password' ? 'active' : '' }}">Change Password</button>
            </div>
        </div>

        @if ($activeTab === 'profile')
            <form wire:submit="saveProfile" class="profile-form-grid">
                <div class="form-card">
                    <label>Title</label>
                    <input type="text" wire:model.defer="title" placeholder="Mr / Ms / Dr">
                    @error('title') <span class="field-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-card">
                    <label>Username</label>
                    <input type="text" wire:model.defer="username" readonly placeholder="Username">
                    @error('username') <span class="field-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-card">
                    <label>First Name</label>
                    <input type="text" wire:model.defer="firstname" placeholder="First name">
                    @error('firstname') <span class="field-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-card">
                    <label>Middle Name</label>
                    <input type="text" wire:model.defer="middlename" placeholder="Middle name">
                    @error('middlename') <span class="field-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-card">
                    <label>Last Name</label>
                    <input type="text" wire:model.defer="lastname" placeholder="Last name">
                    @error('lastname') <span class="field-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-card">
                    <label>Gender</label>
                    <select wire:model.defer="gender">
                        <option value="">Select gender</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>
                    @error('gender') <span class="field-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-card">
                    <label>Date of Birth</label>
                    <input type="date" wire:model.defer="date_of_birth">
                    @error('date_of_birth') <span class="field-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-card">
                    <label>Email</label>
                    <input type="email" wire:model.defer="email" placeholder="Email address">
                    @error('email') <span class="field-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-card">
                    <label>Mobile</label>
                    <input type="text" wire:model.defer="mobile" placeholder="Mobile number">
                    @error('mobile') <span class="field-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-card">
                    <label>Telephone</label>
                    <input type="text" wire:model.defer="telephone" placeholder="Telephone number">
                    @error('telephone') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-actions full-span">
                    <button type="submit" class="primary-action">Save Profile</button>
                </div>
            </form>
        @endif

        @if ($activeTab === 'image')
            <form wire:submit="saveImage" class="tab-panel single-panel" enctype="multipart/form-data">
                <div class="image-grid">
                    <div class="image-preview-card">
                        <img src="{{ $avatarFile ? $avatarFile->temporaryUrl() : $avatarUrl }}" alt="Profile image preview" class="image-preview">
                        <p>Upload a square image for the best result. Maximum size 2MB.</p>
                    </div>
                    <div class="image-upload-card">
                        <label>Choose Image</label>
                        <input type="file" wire:model="avatarFile" accept="image/*">
                        @error('avatarFile') <span class="field-error">{{ $message }}</span> @enderror
                        <div wire:loading wire:target="avatarFile" class="helper-text">Uploading preview...</div>
                        <button type="submit" class="primary-action">Update Image</button>
                    </div>
                </div>
            </form>
        @endif

        @if ($activeTab === 'password')
            <form wire:submit="changePassword" class="tab-panel password-panel">
                <div class="form-card full-span">
                    <label>Current Password</label>
                    <input type="password" wire:model.defer="currentPassword" placeholder="Current password">
                    @error('currentPassword') <span class="field-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-card">
                    <label>New Password</label>
                    <input type="password" wire:model.defer="newPassword" placeholder="New password">
                    @error('newPassword') <span class="field-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-card">
                    <label>Confirm New Password</label>
                    <input type="password" wire:model.defer="newPasswordConfirmation" placeholder="Confirm new password">
                    @error('newPasswordConfirmation') <span class="field-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-actions full-span">
                    <button type="submit" class="primary-action">Change Password</button>
                </div>
            </form>
        @endif
    </div>
</section>
