// Cypress sample E2E test (requires Cypress installed separately)
// Purpose: visit admin stats page and assert export endpoint responds with an attachment header

describe('Admin stats export', () => {
  it('export endpoint responds with attachment', () => {
    // adjust baseUrl if different
    cy.request({
      url: 'http://127.0.0.1:8000/?r=admin/stats/export',
      followRedirect: false
    }).then((resp) => {
      expect(resp.status).to.eq(200);
      // content-disposition header may include filename
      expect(resp.headers).to.have.property('content-disposition');
      expect(resp.headers['content-disposition']).to.contain('attachment');
    });
  });
});
