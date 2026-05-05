/**
 * Interview Task: System Settings Client
 *
 * The API requires an X-API-Key. Set MOCK_API_KEY to match the server (see TASK.md).
 * TASK: Ensure this client sends the key so requests succeed.
 */

import fetch from 'node-fetch';

const API_BASE = process.env.API_BASE || 'http://localhost:8000/api';

/**
 * Retrieve system settings by one or more codes.
 * @param {string|string[]} codes - Single code (e.g. 'SS0036') or array (e.g. ['SS0019', 'SS0020'])
 * @returns {Promise<Object>} API response with data keyed by code
 */
async function fetchSystemSettings(codes) {
  const apiKey = process.env.MOCK_API_KEY;
  if (!apiKey) {
    throw new Error('Set MOCK_API_KEY to match the mock server (see TASK.md).');
  }

  const codeList = Array.isArray(codes) ? codes : [codes];
  const params = new URLSearchParams();
  codeList.forEach((c) => params.append('codes[]', c));

  const url = `${API_BASE}/system-settings?${params.toString()}`;

  const response = await fetch(url, {
    method: 'GET',
    headers: {
      'Content-Type': 'application/json',
      'X-API-Key': apiKey,
    },
  });

  if (!response.ok) {
    throw new Error(`API error: ${response.status} ${response.statusText}`);
  }

  return response.json();
}

// Run when executed directly
async function main() {
  // Default codes are valid but not the TASK deliverable—edit below or pass codes on the CLI (see TASK.md).
  const codes = process.argv.slice(2).length ? process.argv.slice(2) : ['SS0020', 'SS0021'];
  try {
    const result = await fetchSystemSettings(codes);
    console.log(JSON.stringify(result, null, 2));
  } catch (err) {
    console.error('Error:', err.message);
    process.exit(1);
  }
}

main();
