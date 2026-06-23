<div style="min-height: 100vh; background: #f8fafc; padding: 32px; font-family: Arial, sans-serif; color: #0f172a;">
    <div style="max-width: 720px; margin: 0 auto;">
        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 24px; padding: 32px; box-shadow: 0 20px 50px rgba(15, 23, 42, 0.08);">
            <div style="margin-bottom: 24px;">
                <h1 style="margin: 0 0 8px; font-size: 32px;">Livewire Test Page</h1>
                <p style="margin: 0; color: #475569;">Use this page to confirm whether Livewire events and re-rendering are working.</p>
            </div>

            <div style="display: grid; gap: 18px;">
                <div style="padding: 18px; background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 16px;">
                    <div style="font-size: 14px; color: #1d4ed8; font-weight: 700; margin-bottom: 8px;">Status</div>
                    <div style="font-size: 18px; font-weight: 600;">{{ $message }}</div>
                </div>

                <div style="padding: 18px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 16px;">
                    <div style="font-size: 14px; color: #64748b; margin-bottom: 8px;">Counter</div>
                    <div style="font-size: 40px; font-weight: 800; color: #0f172a;">{{ $count }}</div>
                </div>

                <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                    <button
                        type="button"
                        wire:click="increment"
                        style="padding: 14px 18px; border: 0; border-radius: 14px; background: linear-gradient(135deg, #4f46e5, #4338ca); color: #fff; font-size: 15px; font-weight: 700; cursor: pointer;"
                    >
                        Click Me
                    </button>

                    <button
                        type="button"
                        wire:click="resetCounter"
                        style="padding: 14px 18px; border: 1px solid #cbd5e1; border-radius: 14px; background: #fff; color: #0f172a; font-size: 15px; font-weight: 700; cursor: pointer;"
                    >
                        Reset
                    </button>
                </div>

                <div style="padding: 16px; border-radius: 14px; background: #fefce8; border: 1px solid #fde68a; color: #854d0e; line-height: 1.6;">
                    If clicking <strong>Click Me</strong> changes the counter and message without a full page reload, Livewire is working.
                </div>
            </div>
        </div>
    </div>
</div>
