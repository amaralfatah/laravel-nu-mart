<div class="modal fade-up" id="{{ $id }}" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
    <div class="modal-dialog modal-bottom modal-dialog-scrollable">
        <div class="modal-content rounded-top-lg">
            <!-- Header Modal -->
            <div class="modal-header ">
                <span class="modal-title fw-bold fs-5  " id="modalLabel">
                    {{ $title }}
                </span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Body Modal -->
            <div class="modal-body">
                {{ $slot }}
            </div>

            <!-- Optional Footer -->
            @if ($hasFooter)
            <div class="modal-footer">
                {{ $footer }}
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Footer Slot -->
<!-- <x-slot name="footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
    </x-slot> -->