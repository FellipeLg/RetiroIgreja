// API client wrapper
const API_BASE_URL = process.env.API_URL || 'http://localhost:8000/api';

class APIClient {
  constructor() {
    this.token = localStorage.getItem('token');
    this.churchId = localStorage.getItem('church_id');
  }

  setToken(token) {
    this.token = token;
    localStorage.setItem('token', token);
  }

  setChurchId(churchId) {
    this.churchId = churchId;
    localStorage.setItem('church_id', churchId);
  }

  getHeaders() {
    const headers = { 'Content-Type': 'application/json' };
    if (this.token) {
      headers['Authorization'] = `Bearer ${this.token}`;
    }
    return headers;
  }

  async request(method, endpoint, data = null) {
    try {
      const options = {
        method,
        headers: this.getHeaders(),
      };

      if (data && (method === 'POST' || method === 'PUT')) {
        options.body = JSON.stringify(data);
      }

      const response = await fetch(`${API_BASE_URL}${endpoint}`, options);
      const json = await response.json();

      if (!response.ok) {
        throw new Error(json.message || `HTTP ${response.status}`);
      }

      return json;
    } catch (error) {
      console.error('API Error:', error);
      throw error;
    }
  }

  async get(endpoint) {
    return this.request('GET', endpoint);
  }

  async post(endpoint, data) {
    return this.request('POST', endpoint, data);
  }

  async put(endpoint, data) {
    return this.request('PUT', endpoint, data);
  }

  async delete(endpoint) {
    return this.request('DELETE', endpoint);
  }

  // Auth methods
  async register(churchData) {
    return this.post('/auth/register', churchData);
  }

  async login(credentials) {
    return this.post('/auth/login', credentials);
  }

  async logout() {
    return this.post('/auth/logout', {});
  }

  async refresh() {
    return this.post('/auth/refresh', {});
  }

  async profile() {
    return this.get('/auth/profile');
  }

  // Events
  async getEvents() {
    return this.get('/events');
  }

  async getEvent(id) {
    return this.get(`/events/${id}`);
  }

  async createEvent(data) {
    return this.post('/events', data);
  }

  async updateEvent(id, data) {
    return this.put(`/events/${id}`, data);
  }

  async deleteEvent(id) {
    return this.delete(`/events/${id}`);
  }

  // Registrations
  async submitRegistration(eventId, data) {
    return this.post(`/events/${eventId}/register`, data);
  }

  async getRegistrations(eventId) {
    return this.get(`/events/${eventId}/registrations`);
  }

  async updateRegistrationStatus(regId, status) {
    return this.put(`/registrations/${regId}/status`, { status });
  }

  async exportRegistrations(eventId) {
    const response = await fetch(`${API_BASE_URL}/events/${eventId}/registrations/export/csv`, {
      headers: this.getHeaders(),
    });
    return response.blob();
  }

  async deleteRegistration(id) {
    return this.delete(`/registrations/${id}`);
  }

  // Members
  async getMembers() {
    return this.get('/members');
  }

  async createMember(data) {
    return this.post('/members', data);
  }

  async updateMember(id, data) {
    return this.put(`/members/${id}`, data);
  }

  async deleteMember(id) {
    return this.delete(`/members/${id}`);
  }

  // Plans
  async getPlans() {
    return this.get('/plans');
  }

  // Subscriptions
  async getCurrentSubscription() {
    return this.get('/subscription/current');
  }

  async createCheckout(planId) {
    return this.post('/subscriptions/create-checkout', { plan_id: planId });
  }
}

// Export singleton
const api = new APIClient();
