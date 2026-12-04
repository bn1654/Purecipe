@auth
<div class="profile-modal" id="report-form-modal">
<div class="profile-modal-backdrop" onclick="document.getElementById('report-form-modal').classList.remove('open')"></div>
<div class="profile-modal-box">
<h2>Жалоба</h2>
<form wire:submit="submitReport" class="profile-edit-form">
<div class="form-group">
<label class="form-label" for="report-reason">Причина жалобы</label>
<textarea id="report-reason" class="form-textarea" wire:model="reportReason"
placeholder="Опишите причину жалобы..." style="width:100%;min-height:100px"></textarea>
@error('reportReason')<span class="profile-error">{{ $message }}</span>@enderror
</div>
<div class="profile-modal-actions">
<button type="button" class="btn btn-secondary" onclick="document.getElementById('report-form-modal').classList.remove('open')">Отмена</button>
<button type="submit" class="btn">Отправить</button>
</div>
</form>
</div>
</div>
@endauth