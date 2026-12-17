import AsyncStorage from "@react-native-async-storage/async-storage";
import { StatusBar } from "expo-status-bar";
import { useEffect, useState } from "react";
import {
  ActivityIndicator,
  Alert,
  FlatList,
  Pressable,
  SafeAreaView,
  StyleSheet,
  Text,
  TextInput,
  View,
} from "react-native";

// Android emulator: http://10.0.2.2:8000/api/v1
// Physical device: replace with the Laravel computer LAN address.
const API_URL = "http://172.20.10.3:8000/api/v1";
const TOKEN_KEY = "soa_food_token";

type Product = {
  id: number;
  name: string;
  description?: string;
  effective_price?: number;
  price: string;
  discount_price?: string;
};
type User = { name: string; email: string };
type Order = {
  id: number;
  order_number: string;
  total: string;
  status: string;
  payment_status: string;
};

async function api(path: string, options: RequestInit = {}, token?: string) {
  const response = await fetch(`${API_URL}${path}`, {
    ...options,
    headers: {
      Accept: "application/json",
      "Content-Type": "application/json",
      ...(token ? { Authorization: `Bearer ${token}` } : {}),
      ...(options.headers || {}),
    },
  });
  const body = await response.json().catch(() => ({}));
  if (!response.ok) throw new Error(body.message || "Request failed");
  return body;
}

export default function App() {
  const [token, setToken] = useState<string | null>(null);
  const [user, setUser] = useState<User | null>(null);
  const [products, setProducts] = useState<Product[]>([]);
  const [orders, setOrders] = useState<Order[]>([]);
  const [cartCount, setCartCount] = useState(0);
  const [screen, setScreen] = useState<"home" | "cart" | "orders">("home");
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    AsyncStorage.getItem(TOKEN_KEY).then((savedToken) => {
      if (savedToken) {
        setToken(savedToken);
        loadUser(savedToken);
      } else {
        setLoading(false);
      }
    });
  }, []);

  async function loadUser(authToken: string) {
    try {
      const result = await api("/user", {}, authToken);
      setUser(result.data.user);
      await Promise.all([
        loadProducts(),
        loadCart(authToken),
        loadOrders(authToken),
      ]);
    } catch {
      await AsyncStorage.removeItem(TOKEN_KEY);
      setToken(null);
    } finally {
      setLoading(false);
    }
  }

  async function loadProducts() {
    const result = await api("/products");
    setProducts(result.data.data || []);
  }

  async function loadCart(authToken = token) {
    if (!authToken) return;
    const result = await api("/cart", {}, authToken);
    setCartCount(result.data.count || 0);
  }

  async function loadOrders(authToken = token) {
    if (!authToken) return;
    const result = await api("/orders", {}, authToken);
    setOrders(result.data.data || []);
  }

  async function login(email: string, password: string) {
    const result = await api("/auth/login", {
      method: "POST",
      body: JSON.stringify({ email, password }),
    });
    const authToken = result.data.token;
    await AsyncStorage.setItem(TOKEN_KEY, authToken);
    setToken(authToken);
    setUser(result.data.user);
    await Promise.all([
      loadProducts(),
      loadCart(authToken),
      loadOrders(authToken),
    ]);
  }

  async function addToCart(productId: number) {
    if (!token) return;
    try {
      const result = await api(
        "/cart/items",
        {
          method: "POST",
          body: JSON.stringify({ product_id: productId, quantity: 1 }),
        },
        token,
      );
      setCartCount(result.data.count || 0);
      Alert.alert("Added", "Product added to cart.");
    } catch (error) {
      Alert.alert(
        "Error",
        error instanceof Error ? error.message : "Unable to add product.",
      );
    }
  }

  async function logout() {
    if (token)
      await api("/auth/logout", { method: "POST" }, token).catch(
        () => undefined,
      );
    await AsyncStorage.removeItem(TOKEN_KEY);
    setToken(null);
    setUser(null);
  }

  if (loading)
    return (
      <Centered>
        <ActivityIndicator size="large" color="#16804b" />
      </Centered>
    );
  if (!token || !user) return <LoginScreen onLogin={login} />;

  return (
    <SafeAreaView style={styles.safe}>
      <StatusBar style="dark" />
      <View style={styles.header}>
        <View>
          <Text style={styles.brand}>SOA FOOD</Text>
          <Text style={styles.greeting}>Hello, {user.name}</Text>
        </View>
        <Pressable onPress={logout}>
          <Text style={styles.link}>Logout</Text>
        </Pressable>
      </View>
      {screen === "home" && (
        <FlatList
          data={products}
          keyExtractor={(item) => String(item.id)}
          contentContainerStyle={styles.list}
          ListHeaderComponent={
            <Text style={styles.title}>Fresh groceries</Text>
          }
          renderItem={({ item }) => (
            <ProductCard product={item} onAdd={() => addToCart(item.id)} />
          )}
        />
      )}
      {screen === "cart" && (
        <CartScreen token={token} onChanged={() => loadCart(token)} />
      )}
      {screen === "orders" && (
        <OrderScreen orders={orders} onRefresh={() => loadOrders(token)} />
      )}
      <View style={styles.tabs}>
        <Tab
          label="Shop"
          active={screen === "home"}
          onPress={() => setScreen("home")}
        />
        <Tab
          label={`Cart (${cartCount})`}
          active={screen === "cart"}
          onPress={() => setScreen("cart")}
        />
        <Tab
          label="Orders"
          active={screen === "orders"}
          onPress={() => setScreen("orders")}
        />
      </View>
    </SafeAreaView>
  );
}

function LoginScreen({
  onLogin,
}: {
  onLogin: (email: string, password: string) => Promise<void>;
}) {
  const [email, setEmail] = useState("");
  const [password, setPassword] = useState("");
  const [busy, setBusy] = useState(false);
  return (
    <Centered>
      <Text style={styles.logo}>SOA FOOD</Text>
      <Text style={styles.title}>Welcome back</Text>
      <TextInput
        style={styles.input}
        placeholder="Email"
        autoCapitalize="none"
        keyboardType="email-address"
        value={email}
        onChangeText={setEmail}
      />
      <TextInput
        style={styles.input}
        placeholder="Password"
        secureTextEntry
        value={password}
        onChangeText={setPassword}
      />
      <Pressable
        style={styles.primaryButton}
        disabled={busy}
        onPress={async () => {
          setBusy(true);
          try {
            await onLogin(email, password);
          } catch (error) {
            Alert.alert(
              "Login failed",
              error instanceof Error ? error.message : "Unable to login.",
            );
          } finally {
            setBusy(false);
          }
        }}
      >
        <Text style={styles.buttonText}>
          {busy ? "Signing in..." : "Sign in"}
        </Text>
      </Pressable>
    </Centered>
  );
}

function ProductCard({
  product,
  onAdd,
}: {
  product: Product;
  onAdd: () => void;
}) {
  const price =
    product.effective_price ?? Number(product.discount_price ?? product.price);
  return (
    <View style={styles.card}>
      <Text style={styles.productName}>{product.name}</Text>
      <Text style={styles.description}>
        {product.description || "Fresh quality product"}
      </Text>
      <View style={styles.row}>
        <Text style={styles.price}>${price.toFixed(2)}</Text>
        <Pressable style={styles.smallButton} onPress={onAdd}>
          <Text style={styles.buttonText}>Add</Text>
        </Pressable>
      </View>
    </View>
  );
}

function CartScreen({
  token,
  onChanged,
}: {
  token: string;
  onChanged: () => void;
}) {
  const [cart, setCart] = useState<any>(null);
  useEffect(() => {
    api("/cart", {}, token)
      .then((result) => setCart(result.data))
      .catch(() => undefined);
  }, [token]);
  if (!cart)
    return (
      <Centered>
        <ActivityIndicator color="#16804b" />
      </Centered>
    );
  return (
    <View style={styles.panel}>
      <Text style={styles.title}>Your cart</Text>
      {cart.items?.length ? (
        cart.items.map((item: any) => (
          <View style={styles.row} key={item.id}>
            <Text>
              {item.product.name} x {item.quantity}
            </Text>
            <Text>${Number(item.subtotal).toFixed(2)}</Text>
          </View>
        ))
      ) : (
        <Text style={styles.muted}>Your cart is empty.</Text>
      )}
      <Text style={styles.total}>
        Subtotal: ${Number(cart.subtotal || 0).toFixed(2)}
      </Text>
    </View>
  );
}

function OrderScreen({
  orders,
  onRefresh,
}: {
  orders: Order[];
  onRefresh: () => void;
}) {
  return (
    <View style={styles.panel}>
      <View style={styles.row}>
        <Text style={styles.title}>Orders</Text>
        <Pressable onPress={onRefresh}>
          <Text style={styles.link}>Refresh</Text>
        </Pressable>
      </View>
      {orders.length ? (
        orders.map((order) => (
          <View style={styles.card} key={order.id}>
            <Text style={styles.productName}>#{order.order_number}</Text>
            <Text>Total: ${order.total}</Text>
            <Text style={styles.muted}>
              {order.status} · {order.payment_status}
            </Text>
          </View>
        ))
      ) : (
        <Text style={styles.muted}>No orders yet.</Text>
      )}
    </View>
  );
}

function Tab({
  label,
  active,
  onPress,
}: {
  label: string;
  active: boolean;
  onPress: () => void;
}) {
  return (
    <Pressable onPress={onPress} style={styles.tab}>
      <Text style={active ? styles.activeTab : styles.muted}>{label}</Text>
    </Pressable>
  );
}
function Centered({ children }: { children: React.ReactNode }) {
  return (
    <SafeAreaView style={styles.safe}>
      <View style={styles.center}>{children}</View>
    </SafeAreaView>
  );
}

const styles = StyleSheet.create({
  safe: { flex: 1, backgroundColor: "#f6faf7" },
  center: {
    flex: 1,
    alignItems: "center",
    justifyContent: "center",
    padding: 24,
  },
  header: {
    padding: 20,
    flexDirection: "row",
    justifyContent: "space-between",
    alignItems: "center",
    backgroundColor: "#fff",
  },
  brand: { color: "#16804b", fontWeight: "800", fontSize: 18 },
  greeting: { color: "#667085", marginTop: 4 },
  logo: { color: "#16804b", fontSize: 30, fontWeight: "900", marginBottom: 12 },
  title: {
    color: "#172b1f",
    fontSize: 24,
    fontWeight: "800",
    marginBottom: 16,
  },
  list: { padding: 16, paddingBottom: 90 },
  card: {
    backgroundColor: "#fff",
    padding: 16,
    borderRadius: 14,
    marginBottom: 12,
    shadowColor: "#0d3b24",
    shadowOpacity: 0.06,
    shadowRadius: 8,
    elevation: 2,
  },
  productName: { fontSize: 17, fontWeight: "700", color: "#172b1f" },
  description: { color: "#667085", marginVertical: 8 },
  row: {
    flexDirection: "row",
    justifyContent: "space-between",
    alignItems: "center",
    gap: 10,
  },
  price: { color: "#16804b", fontSize: 18, fontWeight: "800" },
  primaryButton: {
    backgroundColor: "#16804b",
    padding: 15,
    borderRadius: 10,
    width: "100%",
    alignItems: "center",
    marginTop: 8,
  },
  smallButton: {
    backgroundColor: "#16804b",
    paddingVertical: 9,
    paddingHorizontal: 18,
    borderRadius: 8,
  },
  buttonText: { color: "#fff", fontWeight: "700" },
  input: {
    backgroundColor: "#fff",
    borderWidth: 1,
    borderColor: "#d8e5dc",
    borderRadius: 10,
    padding: 14,
    width: "100%",
    marginBottom: 12,
  },
  link: { color: "#16804b", fontWeight: "700" },
  panel: { flex: 1, padding: 16 },
  total: { marginTop: 20, fontSize: 18, fontWeight: "800", color: "#172b1f" },
  muted: { color: "#667085" },
  tabs: {
    position: "absolute",
    bottom: 0,
    left: 0,
    right: 0,
    backgroundColor: "#fff",
    borderTopWidth: 1,
    borderTopColor: "#e5eee8",
    flexDirection: "row",
    justifyContent: "space-around",
    paddingVertical: 16,
  },
  tab: { paddingHorizontal: 12 },
  activeTab: { color: "#16804b", fontWeight: "800" },
});
