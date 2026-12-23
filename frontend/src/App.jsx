import { useMemo, useState } from 'react';
import {
  Activity, ArrowDownRight, ArrowRight, ArrowUpRight, Bell, Check, ChevronDown,
  CircleHelp, Clock3, Droplets, Filter, Gauge, Leaf, MapPin, Menu, MessageCircle,
  Package, Plus, Search, Settings2, ShieldCheck, ShoppingBag, SlidersHorizontal,
  Sparkles, Sprout, Truck, Wrench, X,
} from 'lucide-react';

const sections = [
  { id: 'dashboard', label: 'Tổng quan', number: '01', icon: Gauge },
  { id: 'shop', label: 'Cửa hàng', number: '02', icon: ShoppingBag },
  { id: 'diagnosis', label: 'AI chẩn đoán', number: '03', icon: Sparkles },
  { id: 'fleet', label: 'Drone Health', number: '04', icon: Activity },
  { id: 'service', label: 'Kỹ thuật viên', number: '05', icon: Wrench },
];

const products = [
  { name: 'Bộ cánh quạt carbon T40', category: 'Cánh quạt', price: '1.250.000', stock: 18, tag: 'BÁN CHẠY', color: 'mint', image: 'photo-1523726491678-bf852e717f6a' },
  { name: 'Pin thông minh 30000mAh', category: 'Pin & sạc', price: '8.600.000', stock: 7, tag: 'TƯƠNG THÍCH T40', color: 'sand', image: 'photo-1473341304170-971dccb5ac1e' },
  { name: 'Bơm áp lực XAG V40', category: 'Hệ thống phun', price: '3.450.000', stock: 12, tag: 'CHÍNH HÃNG', color: 'blue', image: 'photo-1501004318641-b39e6451bec6' },
];

const technicians = [
  { name: 'Nguyễn Minh Quân', specialty: 'Động cơ · DJI Agras', distance: '2,4 km', initials: 'MQ', color: 'avatar-green', rating: '4.9' },
  { name: 'Trần Hoàng Phúc', specialty: 'Điện tử · XAG', distance: '5,1 km', initials: 'HP', color: 'avatar-coral', rating: '4.8' },
  { name: 'Lê Thị Hương', specialty: 'Hệ thống phun', distance: '8,6 km', initials: 'TH', color: 'avatar-blue', rating: '5.0' },
];

const imageUrl = (id, width = 900) => `https://images.unsplash.com/${id}?auto=format&fit=crop&w=${width}&q=85`;

function App() {
  const [section, setSection] = useState('dashboard');
  const [query, setQuery] = useState('');
  const [notice, setNotice] = useState('');
  const [mobileOpen, setMobileOpen] = useState(false);
  const [category, setCategory] = useState('Tất cả');
  const [diagnosis, setDiagnosis] = useState('');
  const [diagnosed, setDiagnosed] = useState(false);

  const filteredProducts = useMemo(() => products.filter((product) => {
    const matchesText = `${product.name} ${product.category}`.toLowerCase().includes(query.toLowerCase());
    return matchesText && (category === 'Tất cả' || product.category === category);
  }), [query, category]);

  const notify = (message) => {
    setNotice(message);
    window.setTimeout(() => setNotice(''), 2600);
  };

  const goTo = (id) => {
    setSection(id);
    setMobileOpen(false);
    window.scrollTo({ top: 0, behavior: 'smooth' });
  };

  return (
    <div className="app-shell">
      <div className="utility-bar">
        <div className="utility-left"><span className="live-dot" /> HỆ THỐNG ĐANG HOẠT ĐỘNG <span className="utility-divider" /> THỨ BA, 14 THÁNG 10, 2026</div>
        <div className="utility-right"><MapPin size={13} /> Đồng Tháp, Việt Nam <span className="utility-divider" /> <CircleHelp size={13} /> Trung tâm hỗ trợ</div>
      </div>

      <header className="topbar">
        <button className="mobile-menu icon-button" aria-label="Mở menu" onClick={() => setMobileOpen(!mobileOpen)}>{mobileOpen ? <X /> : <Menu />}</button>
        <button className="brand" onClick={() => goTo('dashboard')} aria-label="AGRI DRONE 360 trang chủ">
          <span className="brand-mark"><Sprout size={20} strokeWidth={2.3} /></span>
          <span className="brand-type">AGRI DRONE <b>360</b><small>FIELD OPERATIONS</small></span>
        </button>
        <nav className={`main-nav ${mobileOpen ? 'nav-open' : ''}`} aria-label="Điều hướng chính">
          {sections.map(({ id, label, number }) => (
            <button key={id} className={section === id ? 'nav-link active' : 'nav-link'} onClick={() => goTo(id)}><span>{number}</span>{label}</button>
          ))}
        </nav>
        <div className="header-actions">
          <button className="icon-button notification-button" aria-label="Thông báo" onClick={() => notify('Bạn đang xem các thông báo mới nhất')}><Bell size={19} /><i /></button>
          <span className="action-divider" />
          <button className="profile-button" onClick={() => notify('Xin chào, Nguyễn Văn An')}><span className="profile-avatar">AN</span><span className="profile-copy"><b>Nguyễn Văn An</b><small>Chủ trang trại</small></span><ChevronDown size={15} /></button>
        </div>
      </header>

      <main className="page-wrap">
        <div className="page-intro">
          <div><div className="breadcrumb"><span>AGRI DRONE 360</span><span>/</span><b>{sections.find((item) => item.id === section)?.label.toUpperCase()}</b></div><p>{section === 'dashboard' ? 'Nền tảng vận hành nông nghiệp chính xác' : 'Quản lý hoạt động · AGRI DRONE 360'}</p></div>
          <button className="date-button" onClick={() => notify('Dữ liệu cập nhật lúc 08:42 hôm nay')}><Clock3 size={15} /> 14 Tháng 10, 2026 <ChevronDown size={14} /></button>
        </div>

        {section === 'dashboard' && <Dashboard goTo={goTo} notify={notify} />}
        {section === 'shop' && <Shop query={query} setQuery={setQuery} category={category} setCategory={setCategory} products={filteredProducts} notify={notify} />}
        {section === 'diagnosis' && <Diagnosis diagnosis={diagnosis} setDiagnosis={setDiagnosis} diagnosed={diagnosed} setDiagnosed={setDiagnosed} goTo={goTo} />}
        {section === 'fleet' && <Fleet notify={notify} />}
        {section === 'service' && <Service notify={notify} />}

        <footer className="footer"><span>© 2026 AGRI DRONE 360</span><span>ĐỒ ÁN QUẢN LÝ DRONE NÔNG NGHIỆP <i /> DEMO GIAO DIỆN</span><button onClick={() => notify('Phiên bản giao diện demo 1.0')}>Về dự án <ArrowRight size={13} /></button></footer>
      </main>
      {notice && <div className="toast"><Check size={16} />{notice}</div>}
    </div>
  );
}

function Dashboard({ goTo, notify }) {
  return <>
    <section className="hero-panel">
      <img className="hero-image" src={imageUrl('photo-1500382017468-9049fed747ef', 1900)} alt="Cánh đồng nông nghiệp nhìn từ trên cao" />
      <div className="hero-overlay" />
      <div className="hero-content">
        <div className="hero-kicker"><span /> TRUNG TÂM ĐIỀU HÀNH DRONE <span className="kicker-line" /></div>
        <h1>Nông nghiệp chính xác,<br /><em>bắt đầu từ mỗi chuyến bay.</em></h1>
        <p>Giám sát thiết bị, chẩn đoán sự cố và kết nối dịch vụ kỹ thuật trên cùng một nền tảng.</p>
        <div className="hero-actions"><button className="button-lime" onClick={() => goTo('diagnosis')}><Sparkles size={16} /> Chẩn đoán với AI <ArrowRight size={15} /></button><button className="button-ghost" onClick={() => goTo('shop')}>Khám phá cửa hàng <ArrowUpRight size={15} /></button></div>
        <div className="hero-caption"><span>10°27' N</span><i /> ĐỒNG BẰNG SÔNG CỬU LONG <span className="caption-right">ẢNH VỆ TINH · 08:42</span></div>
      </div>
      <div className="hero-index">01 <span>/</span> 05</div>
    </section>

    <section className="metric-strip" aria-label="Chỉ số vận hành">
      <Metric icon={Sprout} label="Hiệu suất mùa vụ" value="84" suffix="%" change="12%" note="so với tháng trước" trend="up" />
      <Metric icon={Leaf} label="Sức khỏe cây trồng" value="92" suffix="%" change="ỔN ĐỊNH" note="tín hiệu canh tác" trend="steady" />
      <Metric icon={Droplets} label="Tiết kiệm nước" value="37" suffix="%" change="−18.4 m³" note="lượng nước tháng này" trend="up" />
      <Metric icon={Activity} label="Drone đang hoạt động" value="06" suffix="/ 08" change="02" note="thiết bị cần kiểm tra" trend="alert" />
    </section>

    <section className="content-section start-section">
      <div className="section-heading"><div><span className="section-kicker">WORKSPACE / 01</span><h2>Bắt đầu từ đâu?</h2></div><p>Các công cụ dành cho hoạt động hôm nay.</p></div>
      <div className="quick-grid">
        <QuickCard number="01" icon={Sparkles} title="AI chẩn đoán" description="Khoanh vùng lỗi từ mã cảnh báo và triệu chứng." tone="green" action="Bắt đầu phân tích" onClick={() => goTo('diagnosis')} />
        <QuickCard number="02" icon={Gauge} title="Sức khỏe drone" description="Theo dõi giờ bay, pin và lịch bảo trì thiết bị." tone="lime" action="Mở Drone Health" onClick={() => goTo('fleet')} />
        <QuickCard number="03" icon={Wrench} title="Kết nối kỹ thuật viên" description="Tìm chuyên gia gần trang trại để được hỗ trợ." tone="coral" action="Tìm người hỗ trợ" onClick={() => goTo('service')} />
      </div>
    </section>

    <section className="content-section lower-grid">
      <div className="product-feature">
        <div className="section-heading compact"><div><span className="section-kicker">CURATED FOR YOUR FLEET</span><h2>Phụ tùng nổi bật</h2></div><button className="text-link" onClick={() => goTo('shop')}>Mở cửa hàng <ArrowRight size={14} /></button></div>
        <div className="mini-products">{products.slice(0, 2).map((product) => <ProductCard key={product.name} product={product} notify={notify} compact />)}</div>
      </div>
      <div className="activity-panel">
        <div className="section-heading compact"><div><span className="section-kicker">LIVE FEED / TODAY</span><h2>Hoạt động gần đây</h2></div><button className="dots-button" aria-label="Tùy chọn" onClick={() => notify('Đang hiển thị hoạt động mới nhất')}><SlidersHorizontal size={16} /></button></div>
        <ActivityRow icon={Check} tone="green" title="Hoàn tất chuyến bay #FL-284" detail="DJI Agras T40 · Khu A · 07:48" time="12 phút trước" />
        <ActivityRow icon={Package} tone="amber" title="Pin 02 cần kiểm tra định kỳ" detail="DJI Agras T40 · 198 chu kỳ sạc" time="1 giờ trước" />
        <ActivityRow icon={MessageCircle} tone="blue" title="Kỹ thuật viên đã phản hồi" detail="Yêu cầu #SR-019 · Nguyễn Minh Quân" time="3 giờ trước" />
        <button className="activity-link" onClick={() => goTo('fleet')}>Xem nhật ký thiết bị <ArrowRight size={14} /></button>
      </div>
    </section>
  </>;
}

function Metric({ icon: Icon, label, value, suffix, change, note, trend }) {
  return <article className="metric"><span className={`metric-icon ${trend}`}><Icon size={17} /></span><div className="metric-top"><span>{label}</span><ArrowUpRight size={14} /></div><div className="metric-value">{value}<small>{suffix}</small></div><div className="metric-foot"><b className={trend}>{change}</b><span>{note}</span></div></article>;
}

function QuickCard({ number, icon: Icon, title, description, tone, action, onClick }) {
  return <button className={`quick-card ${tone}`} onClick={onClick}><span className="quick-number">{number} / FIELD TOOL</span><span className="quick-icon"><Icon size={19} /></span><strong>{title}</strong><p>{description}</p><span className="quick-action">{action}<ArrowRight size={14} /></span></button>;
}

function ProductCard({ product, notify, compact = false }) {
  return <article className={`product-card ${compact ? 'compact-card' : ''}`}>
    <div className={`product-visual ${product.color}`}><img src={imageUrl(product.image, 700)} alt={product.name} /><span className="product-tag">{product.tag}</span><button className="product-add" aria-label={`Thêm ${product.name} vào giỏ`} onClick={() => notify(`Đã thêm ${product.name} vào giỏ hàng`)}><Plus size={17} /></button></div>
    <div className="product-info"><span className="product-category">{product.category}</span><h3>{product.name}</h3><div className="product-meta"><strong>{product.price} <small>đ</small></strong><span>Còn {product.stock} sản phẩm</span></div></div>
  </article>;
}

function ActivityRow({ icon: Icon, tone, title, detail, time }) {
  return <div className="activity-row"><span className={`activity-icon ${tone}`}><Icon size={15} /></span><div className="activity-copy"><b>{title}</b><span>{detail}</span></div><time>{time}</time></div>;
}

function Shop({ query, setQuery, category, setCategory, products: shownProducts, notify }) {
  const categories = ['Tất cả', 'Cánh quạt', 'Pin & sạc', 'Hệ thống phun'];
  return <section className="subpage shop-page">
    <div className="subpage-title"><div><span className="section-kicker">02 / LINH KIỆN & PHỤ KIỆN</span><h1>Cửa hàng thiết bị</h1><p>Tìm phụ tùng tương thích và sẵn sàng cho mùa vụ.</p></div><button className="outline-button" onClick={() => notify('Giỏ hàng hiện có 0 sản phẩm')}><ShoppingBag size={16} /> Giỏ hàng <span className="cart-count">0</span></button></div>
    <div className="shop-toolbar"><div className="search-box"><Search size={17} /><input value={query} onChange={(event) => setQuery(event.target.value)} placeholder="Tìm tên linh kiện, dòng drone..." /><kbd>⌘ K</kbd></div><div className="filter-set"><Filter size={15} />{categories.map((item) => <button key={item} className={category === item ? 'filter-chip selected' : 'filter-chip'} onClick={() => setCategory(item)}>{item}</button>)}</div><button className="sort-button" onClick={() => notify('Đang sắp xếp theo mức độ phù hợp')}><Settings2 size={15} /> Phù hợp nhất</button></div>
    <div className="shop-results"><span>{shownProducts.length} SẢN PHẨM PHÙ HỢP</span><span>GIAO HÀNG TOÀN QUỐC <Truck size={14} /></span></div>
    {shownProducts.length ? <div className="shop-grid">{shownProducts.map((product) => <ProductCard key={product.name} product={product} notify={notify} />)}</div> : <div className="empty-state"><Search size={23} /><b>Không tìm thấy sản phẩm</b><span>Thử từ khóa khác hoặc chọn danh mục “Tất cả”.</span></div>}
  </section>;
}

function Diagnosis({ diagnosis, setDiagnosis, diagnosed, setDiagnosed, goTo }) {
  return <section className="subpage diagnosis-page">
    <div className="subpage-title"><div><span className="section-kicker">03 / HỖ TRỢ KỸ THUẬT</span><h1>Chẩn đoán sự cố</h1><p>Khoanh vùng nguyên nhân để biết bước kiểm tra tiếp theo.</p></div><span className="ai-status"><span /> AI ASSISTANT ONLINE</span></div>
    <div className="diagnosis-layout"><div className="diagnosis-form"><div className="form-kicker"><Sparkles size={17} /> BẮT ĐẦU PHÂN TÍCH</div><label htmlFor="drone-model">Dòng drone</label><select id="drone-model"><option>DJI Agras T40</option><option>DJI Agras T30</option><option>XAG V40</option></select><label htmlFor="error-code">Mã lỗi hoặc triệu chứng</label><div className="input-wrap"><input id="error-code" value={diagnosis} onChange={(event) => { setDiagnosis(event.target.value); setDiagnosed(false); }} placeholder="Ví dụ: ESC 30085, động cơ rung..." /><CircleHelp size={16} /></div><span className="field-hint">Mô tả càng chi tiết, kết quả gợi ý càng phù hợp.</span><label className="upload-zone"><input type="file" accept="image/*" onChange={() => {}} /><span className="upload-icon"><Plus size={18} /></span><b>Thêm ảnh thiết bị</b><small>JPG hoặc PNG · Tối đa 10 MB</small></label><button className="button-submit" onClick={() => setDiagnosed(true)}><Sparkles size={16} /> Phân tích sự cố <ArrowRight size={15} /></button><div className="privacy-note"><ShieldCheck size={14} /> Dữ liệu của bạn chỉ dùng để hỗ trợ chẩn đoán.</div></div>
      <div className="diagnosis-result"><div className="result-top"><span className="result-orbit"><Sparkles size={20} /></span><span className="result-label">KẾT QUẢ PHÂN TÍCH</span><span className="result-state">{diagnosed ? 'HOÀN TẤT' : 'ĐANG CHỜ DỮ LIỆU'}</span></div>{diagnosed ? <><h2>{diagnosis ? `Phân tích: ${diagnosis}` : 'Chưa có mã lỗi cụ thể'}</h2><p>Hệ thống ghi nhận triệu chứng có thể liên quan đến cụm điều khiển động cơ. Hãy tắt nguồn trước khi kiểm tra.</p><div className="result-confidence"><span>ĐỘ TIN CẬY GỢI Ý</span><b>87%</b><div><i /></div></div><ol className="check-list"><li><span>01</span><b>Kiểm tra giắc kết nối ESC</b><small>Đảm bảo chân cắm khô và không bị lỏng.</small></li><li><span>02</span><b>Kiểm tra cánh quạt và trục motor</b><small>Tháo pin trước khi thao tác kiểm tra.</small></li></ol><button className="text-link" onClick={() => goTo('service')}>Kết nối kỹ thuật viên <ArrowRight size={14} /></button></> : <div className="result-empty"><div className="scan-graphic"><span /><i /><b>AI</b></div><h2>Sẵn sàng hỗ trợ bạn</h2><p>Nhập mã lỗi hoặc mô tả tình trạng drone để nhận hướng dẫn kiểm tra an toàn.</p><div className="suggestions"><span>MÃ LỖI THƯỜNG GẶP</span><button onClick={() => setDiagnosis('ESC 30085')}>ESC 30085</button><button onClick={() => setDiagnosis('Radar obstacle')}>Radar obstacle</button><button onClick={() => setDiagnosis('Áp suất phun thấp')}>Áp suất phun thấp</button></div></div>}</div>
    </div>
  </section>;
}

function Fleet({ notify }) {
  return <section className="subpage fleet-page"><div className="subpage-title"><div><span className="section-kicker">04 / SỨC KHỎE THIẾT BỊ</span><h1>Đội drone của bạn</h1><p>Thiết bị, giờ bay và lịch bảo trì được cập nhật tại đây.</p></div><button className="button-submit add-device" onClick={() => notify('Tính năng thêm drone sẵn sàng kết nối backend')}><Plus size={16} /> Thêm drone</button></div><div className="fleet-summary"><div><span>TỔNG THIẾT BỊ</span><b>08 <small>drone</small></b></div><div><span>ĐANG HOẠT ĐỘNG</span><b className="good-text">06 <small>thiết bị</small></b></div><div><span>CẦN BẢO TRÌ</span><b className="warn-text">02 <small>thiết bị</small></b></div><div><span>TỔNG GIỜ BAY</span><b>1.284 <small>giờ</small></b></div></div><div className="table-wrap"><div className="table-heading"><div><span className="section-kicker">FLEET OVERVIEW</span><h2>Danh sách thiết bị</h2></div><button className="outline-button" onClick={() => notify('Bộ lọc thiết bị')}><SlidersHorizontal size={15} /> Bộ lọc</button></div><table><thead><tr><th>THIẾT BỊ</th><th>TRẠNG THÁI</th><th>PIN</th><th>GIỜ BAY</th><th>BẢO TRÌ TIẾP THEO</th><th /></tr></thead><tbody>{[['DJI Agras T40', 'AG-T40-0241', 'Đang hoạt động', '86%', '214 giờ', '18 Tháng 10'], ['XAG V40', 'AG-V40-0108', 'Đang hoạt động', '72%', '186 giờ', '22 Tháng 10'], ['DJI Agras T30', 'AG-T30-0062', 'Cần kiểm tra', '38%', '302 giờ', 'Quá hạn 2 ngày'], ['DJI Agras T40', 'AG-T40-0193', 'Đang sạc', '54%', '198 giờ', '26 Tháng 10']].map((row) => <tr key={row[1]}><td><span className="device-thumb"><Activity size={17} /></span><span><b>{row[0]}</b><small>{row[1]}</small></span></td><td><span className={`status-pill ${row[2] === 'Cần kiểm tra' ? 'warning' : 'normal'}`}><i />{row[2]}</span></td><td><div className="battery"><span><i style={{ width: row[3] }} /></span>{row[3]}</div></td><td>{row[4]}</td><td className={row[5].startsWith('Quá') ? 'warn-text' : ''}>{row[5]}</td><td><button className="row-action" onClick={() => notify(`Đang mở hồ sơ ${row[0]}`)}><ArrowRight size={16} /></button></td></tr>)}</tbody></table></div></section>;
}

function Service({ notify }) {
  return <section className="subpage service-page"><div className="subpage-title"><div><span className="section-kicker">05 / MẠNG LƯỚI DỊCH VỤ</span><h1>Đúng chuyên gia, đúng lúc.</h1><p>Kết nối với kỹ thuật viên am hiểu thiết bị và khu vực của bạn.</p></div><button className="outline-button location-button" onClick={() => notify('Vị trí hiện tại: Đồng Tháp, Việt Nam')}><MapPin size={15} /> Đồng Tháp <ChevronDown size={14} /></button></div><div className="service-banner"><div className="map-pattern"><span className="map-road road-one" /><span className="map-road road-two" /><span className="map-road road-three" /><span className="map-pin pin-main"><MapPin size={18} /></span><span className="map-pin pin-small"><Wrench size={13} /></span><span className="map-pin pin-small pin-two"><Wrench size={13} /></span><span className="map-radius" /></div><div className="service-banner-copy"><span className="section-kicker">NEARBY SUPPORT</span><h2>3 kỹ thuật viên<br />đang ở gần bạn.</h2><p>Chuyên gia trong bán kính 10 km sẵn sàng hỗ trợ tận nơi.</p><button className="button-submit" onClick={() => notify('Đã gửi yêu cầu hỗ trợ gần nhất')}><Plus size={16} /> Tạo yêu cầu dịch vụ</button></div></div><div className="technician-heading"><div><span className="section-kicker">VERIFIED EXPERTS</span><h2>Kỹ thuật viên gần đây</h2></div><button className="text-link" onClick={() => notify('Đang hiển thị các chuyên gia quanh bạn')}>Xem tất cả <ArrowRight size={14} /></button></div><div className="technician-list">{technicians.map((tech) => <article className="technician-card" key={tech.name}><span className={`tech-avatar ${tech.color}`}>{tech.initials}<i /></span><div className="tech-info"><h3>{tech.name} <ShieldCheck size={14} /></h3><p>{tech.specialty}</p><span><MapPin size={13} /> {tech.distance} <i /> <b>★ {tech.rating}</b></span></div><button className="contact-button" onClick={() => notify(`Đã gửi lời mời kết nối đến ${tech.name}`)}>Liên hệ <ArrowRight size={14} /></button></article>)}</div></section>;
}

export default App;