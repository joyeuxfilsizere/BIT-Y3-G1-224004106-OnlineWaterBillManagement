const accountType = document.getElementById('account_type');
const customerDetails = document.getElementById('customer-details');
const staffApprovalNote = document.getElementById('staff-approval-note');

function updateRegistrationFields() {
    const isCustomer = accountType.value === 'customer';
    customerDetails.hidden = !isCustomer;
    staffApprovalNote.hidden = isCustomer;

    customerDetails.querySelectorAll('input').forEach((input) => {
        input.required = isCustomer;
    });
}

accountType.addEventListener('change', updateRegistrationFields);
updateRegistrationFields();
