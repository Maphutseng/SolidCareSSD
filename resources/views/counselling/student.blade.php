@extends('layouts.student')

@section('title', 'Counselling Support')
@section('portal_label', 'Student Counselling Portal')
@section('show_logout_action', '0')

@push('styles')
<style>
    .support-hero,
    .panel-card,
    .stat-card,
    .session-card {
        border-radius: 8px;
        border: 1px solid rgba(148, 163, 184, 0.18);
        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.08);
        background: #ffffff;
        color: var(--text-main);
    }

    .support-hero {
        display: grid;
        gap: 0.85rem;
        padding: 1.15rem 1.25rem;
        margin-bottom: 1rem;
    }

    .panel-card,
    .stat-card {
        padding: 1.5rem;
    }

    .panel-card h2,
    .panel-card h4 {
        margin: 0 0 0.65rem;
    }

    .panel-copy,
    .stat-note,
    .safe-box p,
    .session-meta,
    .session-row span {
        color: var(--text-soft);
        line-height: 1.65;
    }

    .submit-button {
        border: 0;
        border-radius: 8px;
        padding: 0.95rem 1.2rem;
        font-weight: 700;
        color: #fff;
        cursor: pointer;
        text-decoration: none;
    }

    .submit-button {
        background: #0f6f49;
    }

    .panel-switch {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.5rem;
        margin-top: 0.9rem;
        max-width: 430px;
        padding: 0.35rem;
        border-radius: 8px;
        background: #eef2f7;
    }

    .panel-tab {
        border: 0;
        border-radius: 8px;
        padding: 0.75rem 0.85rem;
        background: transparent;
        color: #17324d;
        font-weight: 800;
        cursor: pointer;
    }

    .panel-tab.is-active {
        background: #0f6f49;
        color: #ffffff;
        box-shadow: 0 6px 16px rgba(15, 111, 73, 0.18);
    }

    .stat-card {
        display: grid;
        gap: 1rem;
        background: #f8fbff;
    }

    .booking-summary {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1rem;
        margin-bottom: 1.25rem;
    }

    .stat-label {
        display: block;
        color: var(--text-soft);
        text-transform: uppercase;
        letter-spacing: 0.08em;
        font-size: 0.8rem;
        font-weight: 700;
    }

    .stat-value {
        font-size: 2.5rem;
        font-weight: 800;
        color: #0f5132;
        line-height: 1;
    }

    .banner {
        margin-top: 1rem;
        padding: 1rem 1.15rem;
        border-radius: 16px;
        font-weight: 600;
    }

    .banner-success {
        background: #ddf7e7;
        color: #146c43;
    }

    .banner-error {
        background: #fee2e2;
        color: #b91c1c;
    }

    .detail-panel {
        margin-top: 1rem;
    }

    .is-hidden {
        display: none;
    }

    .student-chat-shell {
        display: grid;
        gap: 0.75rem;
    }

    .student-chat-header {
        display: flex;
        justify-content: space-between;
        gap: 1rem;
        align-items: center;
        padding-bottom: 0.75rem;
        border-bottom: 1px solid #e2e8f0;
    }

    .student-chat-header h4 {
        margin-bottom: 0;
    }

    .chat-status-pill {
        display: inline-flex;
        align-items: center;
        min-height: 30px;
        padding: 0.35rem 0.65rem;
        border-radius: 999px;
        background: #eef7f2;
        color: #0f5132;
        font-size: 0.8rem;
        font-weight: 800;
        white-space: nowrap;
    }

    .safe-box {
        padding: 0.75rem 0.9rem;
        border-radius: 8px;
        background: #fffaf0;
        border: 1px solid #fed7aa;
    }

    .safe-box p {
        margin: 0.55rem 0 0;
    }

    .safe-box summary {
        color: #9a3412;
        cursor: pointer;
        font-weight: 800;
    }

    .message-board {
        min-height: 430px;
        max-height: 56vh;
        overflow-y: auto;
        display: grid;
        align-content: start;
        gap: 0.75rem;
        padding: 1.1rem;
        border-radius: 8px;
        border: 1px solid #dbe4ee;
        background: #f3f6fa;
    }

    .chat-message {
        max-width: min(78%, 680px);
        padding: 0.82rem 0.95rem;
        border-radius: 10px;
        line-height: 1.58;
        white-space: pre-wrap;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.06);
    }

    .chat-message.assistant {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        color: #17324d;
    }

    .chat-message.user {
        justify-self: end;
        background: #0f6f49;
        color: #ffffff;
    }

    .chat-message.error {
        background: #fee2e2;
        border: 1px solid #fecaca;
        color: #991b1b;
    }

    .chat-message.typing {
        color: #64748b;
        font-style: italic;
    }

    .chat-composer {
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto;
        gap: 0.75rem;
        align-items: end;
        padding: 0.65rem;
        border: 1px solid #dbe4ee;
        border-radius: 8px;
        background: #ffffff;
    }

    .chat-composer .form-control {
        min-height: 52px;
        max-height: 150px;
        resize: vertical;
        border: 0;
        box-shadow: none;
    }

    .chat-composer .submit-button {
        min-height: 52px;
        white-space: nowrap;
    }

    .booking-panel {
        margin-top: 2rem;
        border-top: 4px solid #0f6f49;
    }

    .booking-panel-header {
        display: grid;
        gap: 0.35rem;
        margin-bottom: 1.2rem;
    }

    .sr-only {
        position: absolute;
        width: 1px;
        height: 1px;
        padding: 0;
        margin: -1px;
        overflow: hidden;
        clip: rect(0, 0, 0, 0);
        white-space: nowrap;
        border: 0;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1rem;
    }

    .form-grid .full-width {
        grid-column: 1 / -1;
    }

    .form-label {
        font-weight: 700;
        color: #17324d;
        margin-bottom: 0.45rem;
    }

    .form-control,
    .form-select {
        border-radius: 8px;
        border: 1px solid #d4dfeb;
        padding: 0.9rem 1rem;
        box-shadow: inset 0 1px 2px rgba(15, 23, 42, 0.03);
    }

    .slot-picker {
        margin-top: 0.85rem;
        display: grid;
        gap: 0.75rem;
    }

    .slot-summary {
        padding: 0.85rem 1rem;
        border-radius: 8px;
        border: 1px solid rgba(15, 118, 110, 0.16);
        background: #f0fdfa;
        color: #115e59;
        font-weight: 800;
    }

    .slot-picker-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(115px, 1fr));
        gap: 0.65rem;
    }

    .slot-button {
        min-height: 46px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        background: #ffffff;
        color: #17324d;
        font-weight: 800;
        cursor: pointer;
    }

    .slot-button.is-selected {
        border-color: #0f766e;
        background: #0f766e;
        color: #ffffff;
    }

    .slot-button.is-booked,
    .slot-button:disabled {
        border-color: #d1d5db;
        background: #f3f4f6;
        color: #94a3b8;
        cursor: not-allowed;
    }

    .booking-conflict {
        display: none;
        padding: 0.75rem 0.9rem;
        border-radius: 8px;
        background: #fee2e2;
        color: #991b1b;
        font-weight: 700;
    }

    .booking-conflict.is-visible {
        display: block;
    }

    .submit-button {
        margin-top: 1rem;
        background: linear-gradient(135deg, #0f766e 0%, #0f5132 100%);
    }

    .sessions-list {
        display: grid;
        gap: 1rem;
        margin-top: 1.25rem;
    }

    .session-card {
        padding: 1.15rem;
    }

    .session-head {
        display: flex;
        justify-content: space-between;
        gap: 1rem;
        align-items: flex-start;
        margin-bottom: 0.9rem;
    }

    .session-status {
        padding: 0.4rem 0.8rem;
        border-radius: 999px;
        background: #fff0cf;
        color: #9a6700;
        font-size: 0.78rem;
        font-weight: 800;
        text-transform: uppercase;
    }

    .session-status.status-scheduled,
    .session-status.status-approved {
        background: #ddf7e7;
        color: #146c43;
    }

    .session-status.status-attended,
    .session-status.status-completed {
        background: #dcfce7;
        color: #166534;
    }

    .session-status.status-cancelled {
        background: #fee2e2;
        color: #b91c1c;
    }

    .session-row {
        margin-top: 0.55rem;
    }

    .session-row strong {
        display: block;
        margin-bottom: 0.2rem;
        color: #17324d;
    }

    @media (max-width: 900px) {
        .support-hero,
        .booking-summary,
        .form-grid {
            grid-template-columns: 1fr;
        }

        .chat-composer {
            grid-template-columns: 1fr;
        }

        .panel-switch {
            max-width: none;
        }

        .student-chat-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .chat-message {
            max-width: 92%;
        }
    }
</style>
@endpush

@section('content')
@php
    $recordedSessions = $bookings->count();
    $pendingSessions = $bookings->where('status', 'pending')->count();
    $defaultPanel = ($errors->any() || session('success')) ? 'book-session' : 'chat-board';
    $campusOptions = ['MP campus', 'Main campus'];
    $sexOptions = ['Male', 'Female', 'Other', 'Prefer not to say'];
    $studyYearOptions = ['1st Year', '2nd Year', '3rd Year', '4th Year'];
    $counsellingReasonOptions = [
        'Grief and loss',
        'Sexual assault',
        'Mental illness',
        'Relationships',
        'Family dynamics',
        'Depression and anxiety',
        'Academic issue',
    ];
@endphp

<section class="support-hero">
    <div>
        <h2>Counselling Support</h2>
        <div class="panel-switch" role="tablist" aria-label="Counselling options">
            <button type="button" class="panel-tab {{ $defaultPanel === 'chat-board' ? 'is-active' : '' }}" data-target-panel="chat-board" role="tab" aria-selected="{{ $defaultPanel === 'chat-board' ? 'true' : 'false' }}">Chatboard</button>
            <button type="button" class="panel-tab {{ $defaultPanel === 'book-session' ? 'is-active' : '' }}" data-target-panel="book-session" role="tab" aria-selected="{{ $defaultPanel === 'book-session' ? 'true' : 'false' }}">Book Counselling</button>
        </div>
    </div>
</section>

@if (session('success'))
    <div class="banner banner-success">{{ session('success') }}</div>
@endif

@if ($errors->any())
    <div class="banner banner-error">{{ $errors->first() }}</div>
@endif

<section class="panel-card detail-panel {{ $defaultPanel !== 'chat-board' ? 'is-hidden' : '' }}" id="student-chat-board" data-panel="chat-board">
    <div class="student-chat-shell">
        <div class="student-chat-header">
            <div>
                <h4>Student Chat Board</h4>
            </div>
            <span class="chat-status-pill">Support chat</span>
        </div>

        <details class="safe-box" id="student-chat-safebox">
            <summary>If You Feel Unsafe</summary>
            <p>If you may act on thoughts of harming yourself or someone else, or you are unsafe right now, contact campus security, local emergency services, the clinic, or someone you trust immediately. This chat can support planning, but it cannot replace urgent in-person help.</p>
        </details>

        <div class="message-board" id="emergency-chat-board" aria-live="polite" role="log"></div>

        <form id="emergency-chat-form" class="chat-composer">
            <div>
                <label for="emergency-message" class="form-label sr-only">Student support message</label>
                <textarea id="emergency-message" class="form-control" rows="2" maxlength="2000" placeholder="Type your message..." aria-label="Student support message" required></textarea>
            </div>
            <button type="submit" class="submit-button" id="emergency-send-button">Send</button>
        </form>
    </div>
</section>

<section class="panel-card detail-panel booking-panel {{ $defaultPanel !== 'book-session' ? 'is-hidden' : '' }}" id="book-session" data-panel="book-session">
    <div class="booking-panel-header">
        <h4>Book Session</h4>
        <p class="panel-copy mb-0">This form is separate from the chat board. Submit it only when you want a counsellor appointment recorded for follow-up.</p>
    </div>

    <div class="booking-summary">
        <div class="stat-card">
            <span class="stat-label">Recorded Sessions</span>
            <div class="stat-value">{{ $recordedSessions }}</div>
        </div>
        <div class="stat-card">
            <span class="stat-label">Pending Sessions</span>
            <div class="stat-value">{{ $pendingSessions }}</div>
        </div>
    </div>

    <form action="{{ route('counselling.bookings.store') }}" method="POST" id="counselling-booking-form" novalidate>
        @csrf
        <div class="form-grid">
            <div>
                <label for="campus" class="form-label">Campus</label>
                <select name="campus" id="campus" class="form-select" required aria-describedby="campus-help">
                    <option value="">Select campus</option>
                    @foreach ($campusOptions as $campusOption)
                        <option value="{{ $campusOption }}" {{ old('campus') === $campusOption ? 'selected' : '' }}>{{ $campusOption }}</option>
                    @endforeach
                </select>
                <div id="campus-help" class="stat-note">Choose the campus where you'd like to attend the session.</div>
            </div>

            <div>
                <label for="sex" class="form-label">Sex</label>
                <select name="sex" id="sex" class="form-select" required>
                    <option value="">Select sex</option>
                    @foreach ($sexOptions as $sexOption)
                        <option value="{{ $sexOption }}" {{ old('sex') === $sexOption ? 'selected' : '' }}>{{ $sexOption }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="programme" class="form-label">Program</label>
                <input type="text" name="programme" id="programme" class="form-control" maxlength="255" value="{{ old('programme') }}" required aria-describedby="programme-help">
                <div id="programme-help" class="stat-note">Your study program helps us match appropriate support.</div>
            </div>

            <div>
                <label for="year_of_study" class="form-label">Year of study</label>
                <select name="year_of_study" id="year_of_study" class="form-select" required>
                    <option value="">Select year of study</option>
                    @foreach ($studyYearOptions as $studyYearOption)
                        <option value="{{ $studyYearOption }}" {{ old('year_of_study') === $studyYearOption ? 'selected' : '' }}>{{ $studyYearOption }}</option>
                    @endforeach
                </select>
            </div>

            <div class="full-width">
                <strong>Select a Date &amp; Time</strong>
                <p class="panel-copy mb-0">Choose your preferred counselling date and time below. Sessions can be requested from 08:00 to 16:30.</p>
            </div>

            <div>
                <label for="preferred_date" class="form-label">Preferred date</label>
                <input
                    type="date"
                    name="preferred_date"
                    id="preferred_date"
                    class="form-control js-preferred-date"
                    min="{{ now()->toDateString() }}"
                    value="{{ old('preferred_date') }}"
                    required
                >
            </div>

            <div>
                <label class="form-label" for="preferred-session-summary">Preferred session</label>
                <input type="hidden" name="preferred_time" id="preferred_time" class="js-preferred-time" value="{{ old('preferred_time') }}" required>
                <div class="slot-picker">
                    <div class="slot-summary" id="preferred-session-summary">Choose a date to see available sessions.</div>
                    <div class="slot-picker-grid js-preferred-slot-grid" id="preferred-slot-grid"></div>
                    <div class="booking-conflict" id="preferred-session-conflict">That counselling session time is already booked. Choose another available slot.</div>
                </div>
            </div>

            <div class="full-width">
                <label for="reason" class="form-label">Cause of counselling</label>
                <select name="reason" id="reason" class="form-select" required aria-describedby="reason-help">
                    <option value="">Select cause of counselling</option>
                    @foreach ($counsellingReasonOptions as $reasonOption)
                        <option value="{{ $reasonOption }}" {{ old('reason') === $reasonOption ? 'selected' : '' }}>{{ $reasonOption }}</option>
                    @endforeach
                </select>
                <div id="reason-help" class="stat-note">If none match, pick the closest option and briefly explain when the counsellor contacts you.</div>
            </div>
        </div>

        <button type="submit" class="submit-button" id="book-session-button">Request Session</button>
    </form>

    <div class="sessions-list">
        @forelse ($bookings as $booking)
            @php
                $statusKey = match (strtolower((string) $booking->status)) {
                    'approved' => 'scheduled',
                    'completed' => 'attended',
                    default => strtolower((string) $booking->status),
                };
            @endphp
            <article class="session-card">
                <div class="session-head">
                    <div>
                        <strong>{{ $booking->student_name }}</strong>
                        <div class="session-meta">Requested {{ $booking->created_at ? $booking->created_at->format('d-m-Y h:i A') : '-' }}</div>
                    </div>
                    <span class="session-status status-{{ $statusKey }}">{{ ucfirst($statusKey) }}</span>
                </div>

                <div class="session-row">
                    <strong>Preferred session</strong>
                    <span>{{ $booking->preferred_date ? $booking->preferred_date->format('d-m-Y') : '-' }} @if ($booking->preferred_time) at {{ $booking->preferred_time }} @endif</span>
                </div>
                <div class="session-row">
                    <strong>Booked session</strong>
                    <span>{{ $booking->appointment_date ? $booking->appointment_date->format('d-m-Y h:i A') : 'Not scheduled yet' }}</span>
                </div>
                <div class="session-row">
                    <strong>Campus</strong>
                    <span>{{ $booking->campus ?: '-' }}</span>
                </div>
                <div class="session-row">
                    <strong>Program</strong>
                    <span>{{ $booking->programme ?: '-' }}</span>
                </div>
                <div class="session-row">
                    <strong>Cause</strong>
                    <span>{{ $booking->reason }}</span>
                </div>
            </article>
        @empty
            <div class="session-card">
                <strong>No booked counselling sessions yet.</strong>
            </div>
        @endforelse
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const panelButtons = Array.from(document.querySelectorAll('[data-target-panel]'));
        const panels = Array.from(document.querySelectorAll('[data-panel]'));

        const activatePanel = function (panelName) {
            panelButtons.forEach(function (button) {
                const isActive = button.dataset.targetPanel === panelName;
                button.classList.toggle('is-active', isActive);
                button.setAttribute('aria-selected', String(isActive));
            });

            panels.forEach(function (panel) {
                panel.classList.toggle('is-hidden', panel.dataset.panel !== panelName);
            });
        };

        panelButtons.forEach(function (button) {
            button.addEventListener('click', function () {
                activatePanel(button.dataset.targetPanel);
            });
        });

        activatePanel('{{ $defaultPanel }}');

        const bookingForm = document.getElementById('counselling-booking-form');
        const campusInput = document.getElementById('campus');
        const preferredDateInput = document.getElementById('preferred_date');
        const preferredTimeInput = document.getElementById('preferred_time');
        const preferredSlotGrid = document.getElementById('preferred-slot-grid');
        const preferredSummary = document.getElementById('preferred-session-summary');
        const preferredConflict = document.getElementById('preferred-session-conflict');
        const unavailableSlots = @json($unavailableSessionSlots ?? []);
        const sessionMinutes = 75;
        const slotGapMinutes = 5;
        const slotIntervalMinutes = sessionMinutes + slotGapMinutes;
        const firstSlotMinutes = 8 * 60;
        const closingMinutes = (16 * 60) + 30;

        const fromMinutes = function (minutesValue) {
            const hour = Math.floor(minutesValue / 60);
            const minute = minutesValue % 60;

            return String(hour).padStart(2, '0') + ':' + String(minute).padStart(2, '0');
        };

        const buildSlotStarts = function () {
            const starts = [];

            for (let minutesValue = firstSlotMinutes; minutesValue + sessionMinutes <= closingMinutes; minutesValue += slotIntervalMinutes) {
                starts.push(fromMinutes(minutesValue));
            }

            return starts;
        };

        const toDisplayTime = function (timeValue) {
            const parts = String(timeValue || '').split(':').map(Number);
            const suffix = parts[0] >= 12 ? 'PM' : 'AM';
            const hour = parts[0] % 12 || 12;

            return String(hour) + ':' + String(parts[1]).padStart(2, '0') + ' ' + suffix;
        };

        const toDisplayDate = function (dateValue) {
            const parts = String(dateValue || '').split('-');

            if (parts.length !== 3) {
                return dateValue || '';
            }

            return parts[2] + '-' + parts[1] + '-' + parts[0];
        };

        const addMinutesToSlot = function (dateValue, timeValue, minutesToAdd) {
            const date = new Date(dateValue + 'T' + timeValue + ':00');
            date.setMinutes(date.getMinutes() + minutesToAdd);

            return date.getFullYear()
                + '-' + String(date.getMonth() + 1).padStart(2, '0')
                + '-' + String(date.getDate()).padStart(2, '0')
                + 'T' + String(date.getHours()).padStart(2, '0')
                + ':' + String(date.getMinutes()).padStart(2, '0');
        };

        const rangesOverlap = function (leftStart, leftEnd, rightStart, rightEnd) {
            return leftStart < rightEnd && rightStart < leftEnd;
        };

        const isPastSlot = function (slotValue) {
            return new Date(slotValue + ':00') < new Date();
        };

        const slotHasConflict = function (slotValue, slotEnd) {
            const campusValue = campusInput ? campusInput.value : '';

            return unavailableSlots.some(function (slot) {
                return (slot.campus === campusValue || slot.campus === '') && rangesOverlap(slotValue, slotEnd, slot.value, slot.end);
            });
        };

        const updatePreferredSummary = function () {
            if (!preferredSummary || !preferredDateInput || !preferredTimeInput) {
                return;
            }

            if (!campusInput || !campusInput.value) {
                preferredSummary.textContent = 'Choose a campus to see available sessions for that campus.';
                return;
            }

            if (!preferredDateInput.value) {
                preferredSummary.textContent = 'Choose a date to see available sessions at ' + campusInput.value + '.';
                return;
            }

            if (!preferredTimeInput.value) {
                preferredSummary.textContent = 'Selected campus: ' + campusInput.value + '. Selected date: ' + toDisplayDate(preferredDateInput.value) + '. Choose an available time.';
                return;
            }

            preferredSummary.textContent = 'Selected session: ' + campusInput.value + ', ' + toDisplayDate(preferredDateInput.value) + ' at ' + toDisplayTime(preferredTimeInput.value);
        };

        const renderPreferredSlots = function () {
            if (!preferredDateInput || !preferredTimeInput || !preferredSlotGrid) {
                return;
            }

            preferredSlotGrid.innerHTML = '';

            if (!campusInput || !campusInput.value || !preferredDateInput.value) {
                preferredTimeInput.value = '';
                updatePreferredSummary();
                return;
            }

            buildSlotStarts().forEach(function (timeValue) {
                const slotValue = preferredDateInput.value + 'T' + timeValue;
                const slotEnd = addMinutesToSlot(preferredDateInput.value, timeValue, sessionMinutes);
                const hasConflict = slotHasConflict(slotValue, slotEnd);
                const isPast = isPastSlot(slotValue);
                const isSelected = preferredTimeInput.value === timeValue;
                const button = document.createElement('button');

                button.type = 'button';
                button.className = 'slot-button';
                button.textContent = toDisplayTime(timeValue);

                if (hasConflict) {
                    button.classList.add('is-booked');
                    button.title = 'This session time is already booked.';
                }

                if (isSelected) {
                    button.classList.add('is-selected');
                }

                if (hasConflict || isPast) {
                    button.disabled = true;
                }

                button.addEventListener('click', function () {
                    preferredTimeInput.value = timeValue;
                    if (preferredConflict) {
                        preferredConflict.classList.remove('is-visible');
                    }
                    renderPreferredSlots();
                    updatePreferredSummary();
                });

                preferredSlotGrid.appendChild(button);
            });

            if (preferredTimeInput.value) {
                const selectedValue = preferredDateInput.value + 'T' + preferredTimeInput.value;
                const selectedEnd = addMinutesToSlot(preferredDateInput.value, preferredTimeInput.value, sessionMinutes);
                const selectedIsUnavailable = slotHasConflict(selectedValue, selectedEnd) || isPastSlot(selectedValue);

                if (selectedIsUnavailable) {
                    preferredTimeInput.value = '';
                    if (preferredConflict) {
                        preferredConflict.classList.add('is-visible');
                    }
                }
            }

            updatePreferredSummary();
        };

        if (preferredDateInput && preferredTimeInput && preferredSlotGrid) {
            const resetPreferredSession = function () {
                preferredTimeInput.value = '';
                if (preferredConflict) {
                    preferredConflict.classList.remove('is-visible');
                }
                renderPreferredSlots();
            };

            if (campusInput) {
                campusInput.addEventListener('change', resetPreferredSession);
            }

            preferredDateInput.addEventListener('change', resetPreferredSession);

            renderPreferredSlots();
        }

        if (bookingForm && preferredTimeInput) {
            bookingForm.addEventListener('submit', function (event) {
                if (!preferredTimeInput.value) {
                    event.preventDefault();
                    if (preferredConflict) {
                        preferredConflict.textContent = 'Choose an available counselling session time before booking.';
                        preferredConflict.classList.add('is-visible');
                    }
                }
            });
        }

        const chatBoard = document.getElementById('emergency-chat-board');
        const chatForm = document.getElementById('emergency-chat-form');
        const chatInput = document.getElementById('emergency-message');
        const sendButton = document.getElementById('emergency-send-button');
        const emergencyReplyUrl = @json(route('counselling.emergency.reply', [], false));
        const initialChatMessages = @json(($chatMessages ?? collect())->map(fn ($message) => [
            'role' => $message->role,
            'content' => $message->content,
        ])->values());
        const welcomeChatMessage = {
            role: 'assistant',
            content: 'Hi. I am here to help you think this through. Tell me what feels hardest right now: exams, workload, relationships, money, or just feeling overwhelmed.'
        };
        const conversation = initialChatMessages.length > 0 ? [...initialChatMessages] : [welcomeChatMessage];

        const appendMessage = function (role, content, extraClass) {
            if (!chatBoard) {
                return;
            }

            const message = document.createElement('div');
            message.className = 'chat-message ' + role + (extraClass ? ' ' + extraClass : '');
            message.textContent = content;
            chatBoard.appendChild(message);
            chatBoard.scrollTop = chatBoard.scrollHeight;
        };

        const removeTypingMessage = function () {
            document.getElementById('emergency-chat-typing')?.remove();
        };

        const showTypingMessage = function () {
            removeTypingMessage();
            appendMessage('assistant', 'Support is responding...', 'typing');
            const typingMessage = chatBoard ? chatBoard.lastElementChild : null;

            if (typingMessage) {
                typingMessage.id = 'emergency-chat-typing';
            }
        };

        conversation.forEach(function (message) {
            appendMessage(message.role, message.content);
        });

        if (chatForm && chatInput && sendButton) {
            chatForm.addEventListener('submit', async function (event) {
                event.preventDefault();

                const message = chatInput.value.trim();
                if (!message) {
                    return;
                }

                appendMessage('user', message);
                conversation.push({ role: 'user', content: message });
                chatInput.value = '';
                sendButton.disabled = true;
                sendButton.textContent = 'Sending...';
                showTypingMessage();

                try {
                    const response = await fetch(emergencyReplyUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        },
                        body: JSON.stringify({
                            message: message,
                            messages: conversation.slice(-8, -1),
                        }),
                    });

                    const contentType = response.headers.get('content-type') || '';
                    const data = contentType.includes('application/json')
                        ? await response.json()
                        : { message: 'Student support chat is unavailable right now. Please refresh and try again.' };

                    if (!response.ok) {
                        throw new Error(data.message || 'Student support chat is unavailable right now.');
                    }

                    removeTypingMessage();

                    appendMessage('assistant', data.reply);
                    conversation.push({ role: 'assistant', content: data.reply });
                } catch (error) {
                    removeTypingMessage();
                    appendMessage('error', error.message || 'Student support chat is unavailable right now.', 'error');
                } finally {
                    sendButton.disabled = false;
                    sendButton.textContent = 'Send';
                    chatInput.focus();
                }
            });
        }

        const preferredSummaryEl = document.getElementById('preferred-session-summary');
        const bookSessionButton = document.getElementById('book-session-button');

        if (preferredSummaryEl) {
            preferredSummaryEl.setAttribute('role', 'status');
            preferredSummaryEl.setAttribute('aria-live', 'polite');
        }

        if (bookingForm && bookSessionButton) {
            bookingForm.addEventListener('submit', function () {
                // simple UX: prevent double submits and show waiting state
                bookSessionButton.disabled = true;
                bookSessionButton.textContent = 'Requesting...';
            });
        }

    });
</script>
@endsection
