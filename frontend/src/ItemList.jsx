import { useEffect, useState } from 'react';
import { getItems } from './api/items';

function ItemList() {
  const [items, setItems] = useState([]);

  useEffect(() => {
    getItems().then(data => setItems(data));
  }, []);

  return (
    <ul>
      {items.map(item => (
        <li key={item.id}>{item.item_name}</li>
      ))}
    </ul>
  );
}

export default ItemList;
