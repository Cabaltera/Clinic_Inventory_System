import React, { useState } from 'react';
import { Plus, Search, Edit2, Trash2, Package, AlertTriangle, TrendingUp, Users } from 'lucide-react';
import { createRoot } from 'react-dom/client';
import 'bootstrap/dist/css/bootstrap.min.css';

export default function ClinicAdminDashboard() {
  const [activeTab, setActiveTab] = useState('inventory');
  const [searchTerm, setSearchTerm] = useState('');
  const [showAddModal, setShowAddModal] = useState(false);
  const [showDeleteConfirm, setShowDeleteConfirm] = useState(false);
  const [itemToDelete, setItemToDelete] = useState(null);

  const [inventory, setInventory] = useState([
    { id: 1, name: 'Surgical Gloves', category: 'PPE', quantity: 250, minStock: 100, price: 15.99, status: 'In Stock' },
    { id: 2, name: 'Face Masks', category: 'PPE', quantity: 500, minStock: 200, price: 8.50, status: 'In Stock' },
    { id: 3, name: 'Syringes (10ml)', category: 'Medical Supplies', quantity: 45, minStock: 50, price: 12.00, status: 'Low Stock' },
    { id: 4, name: 'Bandages', category: 'Medical Supplies', quantity: 180, minStock: 75, price: 5.25, status: 'In Stock' },
    { id: 5, name: 'Alcohol Swabs', category: 'Disinfectants', quantity: 30, minStock: 100, price: 18.75, status: 'Critical' },
  ]);

  const [newItem, setNewItem] = useState({
    name: '',
    category: '',
    quantity: '',
    minStock: '',
    price: ''
  });

  const handleAddItem = () => {
    if (newItem.name && newItem.category && newItem.quantity && newItem.minStock && newItem.price) {
      const quantity = parseInt(newItem.quantity);
      const minStock = parseInt(newItem.minStock);
      let status = 'In Stock';
      if (quantity <= minStock * 0.5) status = 'Critical';
      else if (quantity <= minStock) status = 'Low Stock';

      setInventory([...inventory, {
        id: inventory.length + 1,
        ...newItem,
        quantity,
        minStock,
        price: parseFloat(newItem.price),
        status
      }]);
      setNewItem({ name: '', category: '', quantity: '', minStock: '', price: '' });
      setShowAddModal(false);
    }
  };

  const confirmDelete = (item) => {
    setItemToDelete(item);
    setShowDeleteConfirm(true);
  };

  const handleDeleteItem = () => {
    if (itemToDelete) {
      setInventory(inventory.filter(item => item.id !== itemToDelete.id));
      setShowDeleteConfirm(false);
      setItemToDelete(null);
    }
  };

  const filteredInventory = inventory.filter(item =>
    item.name.toLowerCase().includes(searchTerm.toLowerCase()) ||
    item.category.toLowerCase().includes(searchTerm.toLowerCase())
  );

  const stats = {
    totalItems: inventory.length,
    lowStock: inventory.filter(item => item.status === 'Low Stock' || item.status === 'Critical').length,
    totalValue: inventory.reduce((sum, item) => sum + (item.quantity * item.price), 0),
    categories: [...new Set(inventory.map(item => item.category))].length
  };

  return (
    <div className="min-h-screen" style={{ backgroundImage: 'linear-gradient(to bottom right, #dbeafe, #ffffff)' }}>
      {/* Header */}
      <header className="bg-white border-bottom shadow-sm" style={{ borderBottomWidth: '2px', borderBottomColor: '#dbeafe' }}>
        <div className="container-fluid px-4 py-4">
          <div className="row align-items-center">
            <div className="col-md-6">
              <div className="d-flex align-items-center">
                <div className="bg-primary p-2 rounded me-3">
                  <Package className="text-white" size={32} />
                </div>
                <div>
                  <h1 className="h3 text-primary fw-bold mb-0">Clinic Inventory</h1>
                  <p className="small text-muted mb-0">Admin Dashboard</p>
                </div>
              </div>
            </div>
            <div className="col-md-6 text-end">
              <div className="bg-light px-4 py-2 rounded d-inline-block">
                <p className="small text-primary mb-0">Admin User</p>
                <p className="small fw-bold mb-0">Dr. Smith</p>
              </div>
            </div>
          </div>
        </div>
      </header>

      {/* Stats Cards */}
      <div className="container-fluid px-4 py-4">
        <div className="row g-4 mb-4">
          <div className="col-md-3">
            <div className="card border-start h-100 shadow-sm" style={{ borderLeftWidth: '4px', borderLeftColor: '#0d6efd' }}>
              <div className="card-body">
                <div className="d-flex justify-content-between align-items-center">
                  <div>
                    <p className="small text-primary fw-semibold mb-1">Total Items</p>
                    <h2 className="h1 text-primary fw-bold mb-0">{stats.totalItems}</h2>
                  </div>
                  <Package className="text-primary" size={40} style={{ opacity: 0.75 }} />
                </div>
              </div>
            </div>
          </div>

          <div className="col-md-3">
            <div className="card border-start h-100 shadow-sm" style={{ borderLeftWidth: '4px', borderLeftColor: '#ffc107' }}>
              <div className="card-body">
                <div className="d-flex justify-content-between align-items-center">
                  <div>
                    <p className="small text-warning fw-semibold mb-1">Low Stock</p>
                    <h2 className="h1 text-warning fw-bold mb-0">{stats.lowStock}</h2>
                  </div>
                  <AlertTriangle className="text-warning" size={40} style={{ opacity: 0.75 }} />
                </div>
              </div>
            </div>
          </div>

          <div className="col-md-3">
            <div className="card border-start h-100 shadow-sm" style={{ borderLeftWidth: '4px', borderLeftColor: '#198754' }}>
              <div className="card-body">
                <div className="d-flex justify-content-between align-items-center">
                  <div>
                    <p className="small text-success fw-semibold mb-1">Total Value</p>
                    <h2 className="h1 text-success fw-bold mb-0">${stats.totalValue.toFixed(2)}</h2>
                  </div>
                  <TrendingUp className="text-success" size={40} style={{ opacity: 0.75 }} />
                </div>
              </div>
            </div>
          </div>

          <div className="col-md-3">
            <div className="card border-start h-100 shadow-sm" style={{ borderLeftWidth: '4px', borderLeftColor: '#0dcaf0' }}>
              <div className="card-body">
                <div className="d-flex justify-content-between align-items-center">
                  <div>
                    <p className="small text-info fw-semibold mb-1">Categories</p>
                    <h2 className="h1 text-info fw-bold mb-0">{stats.categories}</h2>
                  </div>
                  <Users className="text-info" size={40} style={{ opacity: 0.75 }} />
                </div>
              </div>
            </div>
          </div>
        </div>

        {/* Main Content */}
        <div className="card shadow-lg">
          <div className="card-body">
            {/* Toolbar */}
            <div className="row mb-4 g-3">
              <div className="col-md-8">
                <div className="input-group">
                  <span className="input-group-text bg-light border-end-0">
                    <Search className="text-primary" size={20} />
                  </span>
                  <input
                    type="text"
                    className="form-control border-start-0 ps-0"
                    placeholder="Search inventory..."
                    value={searchTerm}
                    onChange={(e) => setSearchTerm(e.target.value)}
                  />
                </div>
              </div>
              <div className="col-md-4 text-end">
                <button
                  onClick={() => setShowAddModal(true)}
                  className="btn btn-primary w-100 fw-semibold"
                >
                  <Plus className="me-2" size={20} />
                  Add Item
                </button>
              </div>
            </div>

            {/* Inventory Table */}
            <div className="table-responsive">
              <table className="table table-hover align-middle">
                <thead className="table-primary">
                  <tr>
                    <th className="fw-bold">Item Name</th>
                    <th className="fw-bold">Category</th>
                    <th className="fw-bold">Quantity</th>
                    <th className="fw-bold">Min Stock</th>
                    <th className="fw-bold">Price</th>
                    <th className="fw-bold">Status</th>
                    <th className="fw-bold text-center">Actions</th>
                  </tr>
                </thead>
                <tbody>
                  {filteredInventory.map((item) => (
                    <tr key={item.id}>
                      <td className="fw-semibold">{item.name}</td>
                      <td>{item.category}</td>
                      <td className="fw-bold">{item.quantity}</td>
                      <td className="text-muted">{item.minStock}</td>
                      <td>${item.price.toFixed(2)}</td>
                      <td>
                        <span className={`badge ${
                          item.status === 'In Stock' ? 'bg-success' :
                          item.status === 'Low Stock' ? 'bg-warning text-dark' :
                          'bg-danger'
                        }`}>
                          {item.status}
                        </span>
                      </td>
                      <td>
                        <div className="d-flex justify-content-center gap-2">
                          <button className="btn btn-sm btn-outline-primary">
                            <Edit2 size={16} />
                          </button>
                          <button
                            onClick={() => confirmDelete(item)}
                            className="btn btn-sm btn-outline-danger"
                          >
                            <Trash2 size={16} />
                          </button>
                        </div>
                      </td>
                    </tr>
                  ))}
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      {/* Add Item Modal */}
      {showAddModal && (
        <div className="modal d-block" style={{ backgroundColor: 'rgba(0,0,0,0.5)' }} onClick={() => setShowAddModal(false)}>
          <div className="modal-dialog modal-dialog-centered" onClick={(e) => e.stopPropagation()}>
            <div className="modal-content">
              <div className="modal-header bg-primary text-white">
                <h5 className="modal-title fw-bold">Add New Item</h5>
                <button type="button" className="btn-close btn-close-white" onClick={() => setShowAddModal(false)}></button>
              </div>
              <div className="modal-body">
                <div className="mb-3">
                  <label className="form-label fw-semibold">Item Name</label>
                  <input
                    type="text"
                    className="form-control"
                    placeholder="Enter item name"
                    value={newItem.name}
                    onChange={(e) => setNewItem({...newItem, name: e.target.value})}
                  />
                </div>
                <div className="mb-3">
                  <label className="form-label fw-semibold">Category</label>
                  <input
                    type="text"
                    className="form-control"
                    placeholder="Enter category"
                    value={newItem.category}
                    onChange={(e) => setNewItem({...newItem, category: e.target.value})}
                  />
                </div>
                <div className="mb-3">
                  <label className="form-label fw-semibold">Quantity</label>
                  <input
                    type="number"
                    className="form-control"
                    placeholder="Enter quantity"
                    value={newItem.quantity}
                    onChange={(e) => setNewItem({...newItem, quantity: e.target.value})}
                  />
                </div>
                <div className="mb-3">
                  <label className="form-label fw-semibold">Minimum Stock Level</label>
                  <input
                    type="number"
                    className="form-control"
                    placeholder="Enter minimum stock"
                    value={newItem.minStock}
                    onChange={(e) => setNewItem({...newItem, minStock: e.target.value})}
                  />
                </div>
                <div className="mb-3">
                  <label className="form-label fw-semibold">Price</label>
                  <input
                    type="number"
                    step="0.01"
                    className="form-control"
                    placeholder="Enter price"
                    value={newItem.price}
                    onChange={(e) => setNewItem({...newItem, price: e.target.value})}
                  />
                </div>
              </div>
              <div className="modal-footer">
                <button type="button" className="btn btn-secondary" onClick={() => setShowAddModal(false)}>
                  Cancel
                </button>
                <button type="button" className="btn btn-primary" onClick={handleAddItem}>
                  Add Item
                </button>
              </div>
            </div>
          </div>
        </div>
      )}

      {/* Delete Confirmation Modal */}
      {showDeleteConfirm && (
        <div className="modal d-block" style={{ backgroundColor: 'rgba(0,0,0,0.5)' }} onClick={() => setShowDeleteConfirm(false)}>
          <div className="modal-dialog modal-dialog-centered" onClick={(e) => e.stopPropagation()}>
            <div className="modal-content">
              <div className="modal-header bg-danger text-white">
                <h5 className="modal-title fw-bold">Confirm Delete</h5>
                <button type="button" className="btn-close btn-close-white" onClick={() => setShowDeleteConfirm(false)}></button>
              </div>
              <div className="modal-body">
                <div className="text-center py-3">
                  <Trash2 className="text-danger mb-3" size={48} />
                  <h5 className="mb-3">Are you sure you want to delete this item?</h5>
                  <p className="text-muted mb-0">
                    <strong>{itemToDelete?.name}</strong> will be permanently removed from the inventory.
                  </p>
                </div>
              </div>
              <div className="modal-footer">
                <button type="button" className="btn btn-secondary" onClick={() => setShowDeleteConfirm(false)}>
                  Cancel
                </button>
                <button type="button" className="btn btn-danger" onClick={handleDeleteItem}>
                  Delete Item
                </button>
              </div>
            </div>
          </div>
        </div>
      )}
    </div>
  );
}

// Mount the component
const container = document.getElementById('admin-dashboard');
if (container) {
  const root = createRoot(container);
  root.render(<ClinicAdminDashboard />);
}
