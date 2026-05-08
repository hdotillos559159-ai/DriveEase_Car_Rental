- [ ] Add logic when deleting a customer account: mark their rentals as cancelled/completed (except completed) and free the associated cars (status -> available if stock allows)
- [ ] Update ProfileController@destroy (customer self-delete) to perform the cleanup inside a DB transaction
- [ ] Update Admin\UserController@destroy (admin delete) to perform the same cleanup
- [ ] Add shared private method/helper to avoid duplicated code
- [x] Quick test plan: create rental, delete customer, confirm car becomes Available and no longer Rented



