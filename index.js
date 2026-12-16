// Minimal Node entrypoint required by Vercel's generic Node framework preset.
// All application traffic is routed to the PHP function in vercel.json.
module.exports = (_request, response) => {
  response.statusCode = 404;
  response.end('Not found');
};
