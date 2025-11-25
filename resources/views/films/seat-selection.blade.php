@php
    $reservations = \App\Models\Reservation::where('seance_id', $seance->id)
        ->where('statut', '!=', 'annulee')
        ->get();
    
    $reservedSeats = [];
    foreach ($reservations as $reservation) {
        $seats = array_map('trim', explode(',', $reservation->sieges_reserves));
        $reservedSeats = array_merge($reservedSeats, $seats);
    }
    
    $rows = range('A', 'H');
    $seatsPerRow = 12;
@endphp

<div class="seat-selection-container">
    <h2 style="text-align: center; margin-bottom: 2rem; font-size: 1.75rem; font-weight: 600;">Select Your Seats</h2>
    
    <div class="screen-container">
        <div class="screen"></div>
        <div class="screen-label">Screen</div>
    </div>

    <div class="seat-map">
        @foreach ($rows as $rowLetter)
            <div class="seat-row">
                <div class="seat-label">{{ $rowLetter }}</div>
                @for ($seatNumber = 1; $seatNumber <= $seatsPerRow; $seatNumber++)
                    @php
                        $seatId = $rowLetter . $seatNumber;
                        $seatClass = in_array($seatId, $reservedSeats) ? 'unavailable' : 'available';
                    @endphp
                    <div class="seat {{ $seatClass }}" data-seat-id="{{ $seatId }}"></div>
                @endfor
                <div class="seat-label">{{ $rowLetter }}</div>
            </div>
        @endforeach
    </div>

    <div class="seat-legend">
        <div class="legend-item">
            <div class="seat mini available"></div>
            <span>Available</span>
        </div>
        <div class="legend-item">
            <div class="seat mini selected"></div>
            <span>Selected</span>
        </div>
        <div class="legend-item">
            <div class="seat mini unavailable"></div>
            <span>Unavailable</span>
        </div>
    </div>

    <div class="selected-seats text-center mt-6"></div>
</div>

@auth
    <form action="{{ route('reservations.store') }}" method="POST">
        @csrf
        <input type="hidden" name="seance_id" value="{{ $seance->id }}">
        <input type="hidden" name="sieges_reserves" id="sieges_reserves_input" value="">
        
        <section class="summary-section">
            <div class="order-summary">
                <h2 style="text-align: center; margin-bottom: 1.5rem;">Booking Summary</h2>
                <div class="summary-details">
                    <div class="summary-row">
                        <span style="color: #666;">Movie</span>
                        <span class="selected-movie" style="font-weight: 600;">{{ $film->titre }}</span>
                    </div>
                    <div class="summary-row">
                        <span style="color: #666;">Date</span>
                        <span class="selected-date" style="font-weight: 600;">{{ \Carbon\Carbon::parse($seance->date_heure)->format('l, d M Y') }}</span>
                    </div>
                    <div class="summary-row">
                        <span style="color: #666;">Show time</span>
                        <span class="selected-time" style="font-weight: 600;">{{ \Carbon\Carbon::parse($seance->date_heure)->format('H:i') }}</span>
                    </div>
                    <div class="summary-row">
                        <span style="color: #666;">Theater</span>
                        <span style="font-weight: 600;">{{ $seance->salle->nom }}</span>
                    </div>
                    <div class="summary-row">
                        <span style="color: #666;">Seats</span>
                        <span id="selected-seats-display" style="font-weight: 600;">-</span>
                    </div>
                    <div class="summary-row">
                        <span style="color: #666;">Price per ticket</span>
                        <span style="font-weight: 600;">{{ $seance->prix }} DT</span>
                    </div>
                    <div class="summary-row total">
                        <span>Total Amount</span>
                        <span class="total-amount" style="font-size: 1.5rem;">0.00 DT</span>
                    </div>
                </div>
                <button class="payment-button btn-primary full-width disabled" type="submit" id="reserve-button" disabled style="margin-top: 1.5rem; padding: 1rem; font-size: 1.125rem; font-weight: 600;">
                    Complete Booking
                </button>
            </div>
        </section>
    </form>
@else
    <div class="login-required" style="text-align:center; color:#888; margin-top:1rem;">
        <button class="payment-button btn-primary full-width disabled" disabled>
            Reserve
        </button>
        <div style="margin-top:0.5rem;">Please <a href="{{ route('auth.login.show') }}">sign in</a> to Reserve.</div>
    </div>
@endauth

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const seats = document.querySelectorAll('.seat.available');
    const selectedSeatsElement = document.querySelector('.selected-seats');
    const siegesInput = document.getElementById('sieges_reserves_input');
    const totalAmountElement = document.querySelector('.total-amount');
    const reserveButton = document.getElementById('reserve-button');
    const pricePerTicket = {{ $seance->prix }};

    let selectedSeats = [];

    seats.forEach(seat => {
        seat.addEventListener('click', () => {
            const seatId = seat.getAttribute('data-seat-id');
            
            if (seat.classList.contains('selected')) {
                seat.classList.remove('selected');
                selectedSeats = selectedSeats.filter(id => id !== seatId);
            } else {
                seat.classList.add('selected');
                selectedSeats.push(seatId);
            }
            
            updateSummary();
        });
    });

    function updateSummary() {
        const seatCount = selectedSeats.length;
        const total = seatCount * pricePerTicket;
        
        if (siegesInput) {
            siegesInput.value = selectedSeats.join(',');
        }
        
        if (totalAmountElement) {
            totalAmountElement.textContent = total.toFixed(2) + ' DT';
        }
        
        if (selectedSeatsElement) {
            selectedSeatsElement.textContent = seatCount > 0 
                ? `You've selected ${seatCount} seat${seatCount > 1 ? 's' : ''}: ${selectedSeats.join(', ')}` 
                : 'No seats selected';
        }
        
        const selectedSeatsDisplay = document.getElementById('selected-seats-display');
        if (selectedSeatsDisplay) {
            selectedSeatsDisplay.textContent = seatCount > 0 ? selectedSeats.join(', ') : '-';
        }
        
        if (reserveButton) {
            if (seatCount > 0) {
                reserveButton.removeAttribute('disabled');
                reserveButton.classList.remove('disabled');
            } else {
                reserveButton.setAttribute('disabled', 'disabled');
                reserveButton.classList.add('disabled');
            }
        }
    }

    updateSummary();
});
</script>
@endpush

