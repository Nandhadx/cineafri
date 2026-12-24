<div class="form-floating mb-3" id="membership-navigator">
    <select class="form-select" id="membershipType" aria-label="Membership Type" name="membershipType" onchange="navigateTo(event)">
        <option value="1" {{ (request()->routeIs('join.individual')) ? 'selected': '' }}>Indivdual Membership</option>
        <option value="2" {{ (request()->routeIs('join.corporate')) ? 'selected': '' }}>Company Membership</option>
    </select>
    <label class="text-uppercase" for="membershipType">Membership Type</label>
</div>
<script>
    const navigateTo = e => {
        const value = e.target.value;
        if (value == 1 ) {
            window.location.href = "{{ route('join.individual') }}";
        } else {
            window.location.href = "{{ route('join.corporate') }}";
        }
    }
</script>
